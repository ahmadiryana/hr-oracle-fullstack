<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;


class EmployeeController extends Controller
{
    public function index(): View
    {
        // Eager Loading: Mengambil data karyawan sekaligus departemennya dalam 1 paket efisien
        $employees = Employee::with('department')
            ->orderBy('emp_id', 'asc')
            ->get();

        $departments = Department::orderBy('dept_name', 'asc')->get();
        
        return view('employees.index', compact('employees', 'departments'));
    }

    // Menampilkan halaman formulir tambah karyawan
    public function create(): View
    {
        $departments = Department::orderBy('dept_name', 'asc')->get();
        return view('employees.create', compact('departments'));
    }

    // Menerima data form, memvalidasi, lalu menyimpan ke Oracle
    public function store(Request $request): RedirectResponse
    {
        // TUGAS 1: Lengkapi aturan validasi berikut
        // - nip: wajib diisi, maksimal 20 karakter, dan unik di tabel employees kolom nip
        // - full_name: wajib diisi, maksimal 150 karakter
        // - dept_id: wajib diisi dan harus ada di tabel departments kolom dept_id
        // - salary: wajib diisi, berupa angka, minimal 1000000
        $validated = $request->validate([
            'nip' => 'required|max:20|unique:employees,nip',
            'full_name' => 'required|max:150',
            'dept_id' => 'required|exists:departments,dept_id',
            'salary' => 'required|numeric|min:1000000',
        ]);

        // Simpan data hasil validasi ke tabel employees menggunakan Eloquent
        // (Kolom hire_date tidak perlu dikirim karena Oracle sudah punya DEFAULT SYSDATE)
        Employee::create($validated);
        // Redirect kembali ke daftar karyawan sambil membawa pesan sukses sementara (Flash Session)
        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan baru berhasil disimpan ke Oracle!');
    }

    // Menampilkan form edit berisi data karyawan yang dipilih (Route Model Binding)
    public function edit(Employee $employee): View
    {
        $departments = Department::orderBy('dept_name', 'asc')->get();
        return view('employees.edit', compact('employee', 'departments'));
    }

    // Memperbarui data karyawan di Oracle Database
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            // Mengecualikan emp_id milik karyawan yang sedang diedit agar NIP lamanya tidak dianggap duplikat
            'nip' => 'required|max:20|unique:employees,nip,' . $employee->emp_id . ',emp_id',
            'full_name' => 'required|max:150',
            'dept_id' => 'required|exists:departments,dept_id',
            'salary' => 'required|numeric|min:1000000',
        ]);

        // Perbarui data $employee dengan array $validated
        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui!');
    }

    // Menghapus data karyawan dari Oracle Database
    public function destroy(Employee $employee): RedirectResponse
    {
        // Hapus data $employee dari Oracle menggunakan method delete()
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil dihapus!');
    }

    // Memanggil Stored Procedure Oracle untuk menaikkan gaji 1 departemen sekaligus
    public function raiseSalaryByDepartment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dept_id' => 'required|exists:departments,dept_id',
            'percentage' => 'required|numeric|min:1|max:50',
        ]);

        // Panggil Stored Procedure 'sp_update_salary_by_dept' menggunakan DB::statement()
        // Wajib pakai named binding (:dept_id, :percentage) agar aman dari SQL Injection!
        DB::statement('BEGIN sp_update_salary_by_dept(:dept_id, :percentage); END;', [
            'dept_id' => $validated['dept_id'],
            'percentage' => $validated['percentage'],
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', "Gaji departemen berhasil dinaikkan sebesar {$validated['percentage']}% via Oracle Stored Procedure!");
    }

    // Menampilkan riwayat perubahan gaji hasil rekaman Trigger Oracle
    public function salaryLogs(): View
    {
        // Ambil data dari tabel 'salary_audit_logs' yang di-JOIN dengan 'employees'
        // Urutkan dari yang paling baru (log_id DESC)
        $logs = DB::table('salary_audit_logs as l')
            ->leftJoin('employees as e', 'l.emp_id', '=', 'e.emp_id')
            ->select('l.log_id', 'l.emp_id', 'e.nip', 'e.full_name', 'l.old_salary', 'l.new_salary', 'l.changed_at')
            ->orderBy('l.log_id', 'desc')
            ->get();

        return view('employees.logs', compact('logs'));
    }
}
