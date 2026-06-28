<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Salary;
use App\Models\User;
use App\Services\EmployeeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SalaryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();

        Department::factory()->create(['code' => 'TI', 'name' => 'Informatica']);
        Position::factory()->create(['code' => 'DEV', 'name' => 'Desenvolvedor', 'base_salary' => 200000]);

        $this->employee = app(EmployeeService::class)->create([
            'full_name' => 'Joao Teste',
            'email' => 'joao@test.com',
            'admission_date' => '2025-01-01',
            'salary' => 200000,
            'department_id' => Department::first()->id,
            'position_id' => Position::first()->id,
        ]);
    }

    public function test_admin_can_list_salaries(): void
    {
        Salary::create([
            'employee_id' => $this->employee->id,
            'reference_month' => '2026-06-01',
            'base_salary' => 50000,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/salaries');
        $response->assertStatus(200);
        $response->assertSee('Joao Teste');
    }

    public function test_admin_can_create_salary(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/salaries', [
            'employee_id' => $this->employee->id,
            'reference_month' => '2026-06',
            'base_salary' => 75000,
            'allowances' => 10000,
            'bonuses' => 5000,
            'deductions' => 8000,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('salaries', [
            'employee_id' => $this->employee->id,
            'base_salary' => '75000.00',
        ]);
    }

    public function test_admin_can_import_salaries_from_csv(): void
    {
        $csv = "codigo_funcionario,salario_base,subsidios,bonus,descontos,observacoes\n"
             . "{$this->employee->employee_code},45000.00,5000.00,2000.00,3500.00,Salario normal\n";

        $file = UploadedFile::fake()->createWithContent('folha.csv', $csv);

        $response = $this->actingAs($this->admin)->post('/admin/salaries/importar', [
            'file' => $file,
            'reference_month' => '2026-06',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('salaries', [
            'employee_id' => $this->employee->id,
            'base_salary' => '45000.00',
            'allowances' => '5000.00',
        ]);
    }

    public function test_admin_can_register_payment(): void
    {
        $salary = Salary::create([
            'employee_id' => $this->employee->id,
            'reference_month' => '2026-06-01',
            'base_salary' => 60000,
        ]);
        $salary->refresh();

        $this->assertEquals('pending', $salary->payment_status);
        $this->assertTrue($salary->isPending());

        $response = $this->actingAs($this->admin)->post("/admin/salaries/{$salary->id}/pagar", [
            'payment_method' => 'transferencia',
            'payment_reference' => 'TRF-12345',
            'paid_at' => '2026-06-20',
        ]);

        $response->assertSessionHas('success');
        $salary->refresh();

        $this->assertTrue($salary->isPaid());
        $this->assertEquals('transferencia', $salary->payment_method);
        $this->assertEquals('TRF-12345', $salary->payment_reference);
    }

    public function test_admin_can_delete_salary(): void
    {
        $salary = Salary::create([
            'employee_id' => $this->employee->id,
            'reference_month' => '2026-06-01',
            'base_salary' => 50000,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/salaries/{$salary->id}");
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('salaries', ['id' => $salary->id]);
    }

    public function test_import_skips_unknown_employee(): void
    {
        $csv = "codigo_funcionario,salario_base\nINEXISTENTE,50000\n";

        $file = UploadedFile::fake()->createWithContent('folha.csv', $csv);

        $response = $this->actingAs($this->admin)->post('/admin/salaries/importar', [
            'file' => $file,
            'reference_month' => '2026-06',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseCount('salaries', 0);
    }

    public function test_admin_can_download_template(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/salaries/modelo');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type');
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type') ?? '');
        $response->assertSee('codigo_funcionario');
    }

    public function test_import_rejects_invalid_month(): void
    {
        $file = UploadedFile::fake()->createWithContent('folha.csv', "codigo_funcionario,salario_base\nF001,1000\n");
        $response = $this->actingAs($this->admin)->post('/admin/salaries/importar', [
            'file' => $file,
            'reference_month' => '2026-13',
        ]);
        $response->assertSessionHasErrors('reference_month');
    }

    public function test_import_rejects_invalid_file_type(): void
    {
        $file = UploadedFile::fake()->createWithContent('folha.pdf', '%PDF-1.4 fake');
        $response = $this->actingAs($this->admin)->post('/admin/salaries/importar', [
            'file' => $file,
            'reference_month' => '2026-06',
        ]);
        $response->assertSessionHasErrors('file');
    }
}
