<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeApiController extends Controller
{
    // GET /api/employees
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->input('per_page', 5);
        $employees = Employee::with('department')
            ->when($request->filled('dept_id'), function ($query) use ($request) {
                $query->where('dept_id', $request->dept_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = strtolower($request->search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$keyword}%"])
                      ->orWhereRaw('LOWER(nip) LIKE ?', ["%{$keyword}%"]);
                });
            })
            ->orderBy('emp_id', 'asc')
            ->paginate($perPage);

        return EmployeeResource::collection($employees);
    }

    // GET /api/employees/{employee}
    public function show(Employee $employee): EmployeeResource
    {
        // Muat relasi 'department' pada $employee menggunakan $employee->load('department');
        // lalu kembalikan dalam bentuk: return new EmployeeResource($employee);
        $employee->load('department');
        return new EmployeeResource($employee);
    }

    // POST /api/employees
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nip' => 'required|max:20|unique:employees,nip',
            'full_name' => 'required|max:150',
            'dept_id' => 'required|exists:departments,dept_id',
            'salary' => 'required|numeric|min:1000000',
        ]);

        // Simpan ke Oracle menggunakan Employee::create($validated),
        // muat relasi departemennya ($employee->load('department')),
        // lalu kembalikan response JSON dengan HTTP status code 201 (Created)
        $employee = Employee::create($validated);
        $employee->load('department');
        return (new EmployeeResource($employee))
            ->response()
            ->setStatusCode(201);
    }

    // PUT|PATCH /api/employees/{employee}
    public function update(Request $request, Employee $employee): EmployeeResource
    {
        $validated = $request->validate([
            'nip' => 'required|max:20|unique:employees,nip,' . $employee->emp_id . ',emp_id',
            'full_name' => 'required|max:150',
            'dept_id' => 'required|exists:departments,dept_id',
            'salary' => 'required|numeric|min:1000000',
        ]);

        // Perbarui data $employee dengan $validated,
        // muat ulang relasi departemennya ($employee->load('department')),
        // lalu kembalikan: return new EmployeeResource($employee);
        $employee->update($validated);
        $employee->load('department');
        return new EmployeeResource($employee);
    }

    // DELETE /api/employees/{employee}
    public function destroy(Employee $employee): JsonResponse
    {
        // Hapus $employee dari Oracle ($employee->delete();),
        // lalu kembalikan response JSON berisi pesan sukses dengan status 200
        $employee->delete();
        return response()->json([
            'message' => 'Data karyawan berhasil dihapus.',
        ], 200);
    }

    // POST /api/employees/raise-salary
    public function raiseSalaryByDepartment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dept_id' => 'required|exists:departments,dept_id',
            'percentage' => 'required|numeric|min:1|max:50',
        ]);

        // Panggil Stored Procedure Oracle 'sp_update_salary_by_dept'
        // menggunakan DB::statement() dengan named binding (:dept_id, :percentage)
        DB::statement("CALL sp_update_salary_by_dept(:dept_id, :percentage)", [
            'dept_id' => $validated['dept_id'],
            'percentage' => $validated['percentage'],
        ]);

        return response()->json([
            'message' => "Gaji departemen berhasil dinaikkan sebesar {$validated['percentage']}% via Oracle Stored Procedure.",
        ]);
    }

    // GET /api/salary-logs
    public function salaryLogs(): JsonResponse
    {
        // Ambil data riwayat dari 'salary_audit_logs' yang di-leftJoin dengan 'employees'
        // urutkan berdasarkan 'l.log_id' secara descending (desc)
        $logs = DB::table('salary_audit_logs as l')
            ->select('l.log_id', 'l.emp_id', 'e.nip', 'e.full_name', 'l.old_salary', 'l.new_salary', 'l.changed_at')
            ->leftJoin('employees as e', 'l.emp_id', '=', 'e.emp_id')
            ->orderBy('l.log_id', 'desc')
            ->get();

        return response()->json([
            'data' => $logs,
        ]);
    }

    // GET /api/employees/export?search=...&dept_id=...
    public function export(Request $request): StreamedResponse
    {
        $employees = Employee::with('department')
            ->when($request->filled('dept_id'), function ($query) use ($request) {
                $query->where('dept_id', $request->dept_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = strtolower($request->search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(full_name) LIKE ?', ["%{$keyword}%"])
                    ->orWhereRaw('LOWER(nip) LIKE ?', ["%{$keyword}%"]);
                });
            })
            ->orderBy('emp_id', 'asc')
            ->get();

        $filename = 'laporan-karyawan-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($employees) {
            $handle = fopen('php://output', 'w');

            // Tulis UTF-8 BOM agar Microsoft Excel di Windows membaca karakter dengan rapi
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header kolom CSV
            fputcsv($handle, ['NIP', 'Nama Lengkap', 'Departemen', 'Lokasi', 'Gaji Pokok', 'Tanggal Masuk']);

            // Lakukan perulangan foreach ($employees as $emp) untuk menulis tiap baris dengan fputcsv()
            foreach ($employees as $emp) {
                fputcsv($handle, [
                    $emp->nip,
                    $emp->full_name,
                    $emp->department?->dept_name ?? '-',
                    $emp->department?->location ?? '-',
                    (float) $emp->salary,
                    $emp->hire_date,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
