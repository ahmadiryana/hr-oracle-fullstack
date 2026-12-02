<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\EmployeeApiController;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

// 1. Rute Publik (Bebas diakses tanpa login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Rute Terproteksi (Wajib membawa Header Authorization: Bearer <TOKEN>)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    // Endpoint PL/SQL Oracle (Taruh di atas apiResource)
    Route::post('/employees/raise-salary', [EmployeeApiController::class, 'raiseSalaryByDepartment']);
    Route::get('/employees/export', [EmployeeApiController::class, 'export']);
    Route::get('/salary-logs', [EmployeeApiController::class, 'salaryLogs']);

    Route::apiResource('employees', EmployeeApiController::class);
    // (Satu baris Route::apiResource(...) ini otomatis membuat 5 endpoint standar REST:
    // GET /api/employees, POST /api/employees, GET /api/employees/{employee}, PUT /api/employees/{employee}, dan DELETE /api/employees/{employee}).

    Route::get('/departments', function () {
        return response()->json([
            'data' => Department::orderBy('dept_name', 'asc')->get(),
        ]);
    });
});