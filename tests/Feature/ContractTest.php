<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Functions;
use App\Models\Position;
use App\Models\User;
use App\Services\EmployeeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Employee $employee;
    protected Position $position;
    protected Functions $function;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();

        Department::factory()->create(['code' => 'TI', 'name' => 'Informatica']);
        $this->position = Position::factory()->create(['code' => 'DEV', 'name' => 'Desenvolvedor', 'base_salary' => 200000]);

        $this->employee = app(EmployeeService::class)->create([
            'full_name' => 'Maria Teste',
            'email' => 'maria@test.com',
            'admission_date' => '2025-01-01',
            'salary' => 200000,
            'department_id' => Department::first()->id,
            'position_id' => $this->position->id,
        ]);

        $this->function = Functions::factory()->create(['name' => 'Desenvolvimento Web']);
    }

    public function test_admin_can_list_contracts(): void
    {
        Contract::factory()->create(['employee_id' => $this->employee->id, 'salary' => 200000]);
        $response = $this->actingAs($this->admin)->get('/admin/contracts');
        $response->assertStatus(200);
        $response->assertSee('Maria Teste');
    }

    public function test_admin_can_create_contract(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/contracts', [
            'employee_id' => $this->employee->id,
            'type' => 'efectivo',
            'start_date' => '2025-01-01',
            'position_id' => $this->position->id,
            'salary' => 250000,
            'status' => 'activo',
            'function_ids' => [$this->function->id],
        ]);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contracts', [
            'employee_id' => $this->employee->id,
            'salary' => 250000,
            'type' => 'efectivo',
        ]);
    }

    public function test_admin_can_view_contract(): void
    {
        $contract = Contract::factory()->create([
            'employee_id' => $this->employee->id,
            'position_id' => $this->position->id,
            'salary' => 150000,
        ]);
        $contract->functions()->attach($this->function->id);

        $response = $this->actingAs($this->admin)->get("/admin/contracts/{$contract->id}");
        $response->assertStatus(200);
        $response->assertSee('150');
        $response->assertSee('Desenvolvimento Web');
    }

    public function test_admin_can_update_contract(): void
    {
        $contract = Contract::factory()->create([
            'employee_id' => $this->employee->id,
            'salary' => 150000,
            'status' => 'activo',
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/contracts/{$contract->id}", [
            'employee_id' => $this->employee->id,
            'type' => 'prazo_determinado',
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'salary' => 180000,
            'status' => 'activo',
        ]);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'salary' => 180000,
            'type' => 'prazo_determinado',
        ]);
    }

    public function test_admin_can_delete_contract(): void
    {
        $contract = Contract::factory()->create(['employee_id' => $this->employee->id]);
        $response = $this->actingAs($this->admin)->delete("/admin/contracts/{$contract->id}");
        $response->assertSessionHas('success');
        $this->assertSoftDeleted($contract);
    }

    public function test_contract_functions_sync_on_create(): void
    {
        $fn2 = Functions::factory()->create(['name' => 'Suporte Tecnico']);
        $this->actingAs($this->admin)->post('/admin/contracts', [
            'employee_id' => $this->employee->id,
            'type' => 'estagio',
            'start_date' => '2025-03-01',
            'salary' => 80000,
            'status' => 'activo',
            'function_ids' => [$this->function->id, $fn2->id],
        ]);
        $contract = Contract::first();
        $this->assertCount(2, $contract->functions);
    }

    public function test_contract_list_can_filter_by_status(): void
    {
        Contract::factory()->create(['employee_id' => $this->employee->id, 'status' => 'activo']);
        Contract::factory()->create(['employee_id' => $this->employee->id, 'status' => 'expirado']);

        $response = $this->actingAs($this->admin)->get('/admin/contracts?status=activo');
        $response->assertStatus(200);
        $response->assertSee('activo');
    }

    public function test_contract_list_can_filter_by_type(): void
    {
        Contract::factory()->create(['employee_id' => $this->employee->id, 'type' => 'efectivo']);
        $response = $this->actingAs($this->admin)->get('/admin/contracts?type=efectivo');
        $response->assertStatus(200);
    }

    public function test_contract_requires_employee(): void
    {
        $admin = $this->admin;
        $response = $this->actingAs($admin)->post('/admin/contracts', [
            'type' => 'efectivo',
            'start_date' => '2025-01-01',
            'salary' => 100000,
            'status' => 'activo',
        ]);
        $response->assertSessionHasErrors('employee_id');
    }
}
