<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmployeeApiTest extends TestCase
{
    // Otomatis ROLLBACK setiap perubahan database setelah masing-masing test selesai
    use DatabaseTransactions;

    public function test_guest_cannot_access_employees_endpoint(): void
    {
        $response = $this->getJson('/api/employees');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_list_employees_with_pagination(): void
    {
        // Login instan di level test menggunakan Sanctum::actingAs()
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/employees?per_page=5');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'meta' => ['current_page', 'last_page', 'total'],
            ]);
    }

    public function test_store_employee_fails_validation_with_invalid_payload(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Mengirim payload kosong dan gaji di bawah batas minimal (1.000.000)
        $response = $this->postJson('/api/employees', [
            'nip' => '',
            'full_name' => '',
            'dept_id' => 999999,
            'salary' => 500000,
        ]);

        // Pastikan status response adalah 422 dan memiliki error validasi
        // untuk kolom 'nip', 'full_name', 'dept_id', dan 'salary'
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nip', 'full_name', 'dept_id', 'salary']);
    }

    public function test_authenticated_user_can_create_update_and_delete_employee(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Ambil 1 departemen yang sudah ada di Oracle
        $dept = Department::firstOrFail();

        // 1. CREATE (POST /api/employees)
        $createResponse = $this->postJson('/api/employees', [
            'nip' => 'TEST999',
            'full_name' => 'Karyawan PHPUnit',
            'dept_id' => $dept->dept_id,
            'salary' => 7500000,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.nip', 'TEST999');

        $empId = $createResponse->json('data.id');

        // 2. UPDATE (PUT /api/employees/{id})
        // Kirim request $this->putJson("/api/employees/{$empId}", [...])
        // untuk mengubah full_name menjadi 'Karyawan PHPUnit Updated' dan salary menjadi 8500000,
        // lalu pastikan statusnya 200 dan data.full_name sesuai.
        $updateResponse = $this->putJson("/api/employees/{$empId}", [
            'nip' => 'TEST999',
            'full_name' => 'Karyawan PHPUnit Updated',
            'dept_id' => $dept->dept_id,
            'salary' => 8500000,
        ]);
        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.full_name', 'Karyawan PHPUnit Updated');

        // 3. DELETE (DELETE /api/employees/{id})
        $deleteResponse = $this->deleteJson("/api/employees/{$empId}");
        $deleteResponse->assertStatus(200);

        // Pastikan data sudah benar-benar hilang dari tabel employees
        $this->assertNull(Employee::find($empId));
    }
}