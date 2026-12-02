<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-oracle', function () {
    $karyawan = DB::select('SELECT * FROM vw_employee_details');
    return response()->json($karyawan);
});

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
// Tips Industri: Keenam route CRUD ini nantinya bisa diringkas menjadi satu baris
// Route::resource('employees', EmployeeController::class);,
// tapi untuk belajar alur HTTP-nya, menuliskannya satu per satu jauh lebih jelas.

Route::post('/employees/raise-salary', [EmployeeController::class, 'raiseSalaryByDepartment'])->name('employees.raise-salary');
Route::get('/salary-logs', [EmployeeController::class, 'salaryLogs'])->name('employees.salary-logs');