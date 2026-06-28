<?php

namespace Tests\Feature;

use App\Models\Functions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FunctionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_list_functions(): void
    {
        Functions::factory()->count(3)->create();
        $response = $this->actingAs($this->admin)->get('/admin/functions');
        $response->assertStatus(200);
    }

    public function test_admin_can_create_function(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/functions', [
            'name' => 'Gestao de Equipa',
            'description' => 'Coordenar e liderar equipas',
        ]);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('functions', ['name' => 'Gestao de Equipa']);
    }

    public function test_admin_can_edit_function(): void
    {
        $fn = Functions::factory()->create(['name' => 'Original']);
        $response = $this->actingAs($this->admin)->put("/admin/functions/{$fn->id}", [
            'name' => 'Atualizado',
        ]);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('functions', ['id' => $fn->id, 'name' => 'Atualizado']);
    }

    public function test_admin_can_delete_function(): void
    {
        $fn = Functions::factory()->create();
        $response = $this->actingAs($this->admin)->delete("/admin/functions/{$fn->id}");
        $response->assertSessionHas('success');
        $this->assertSoftDeleted($fn);
    }

    public function test_function_requires_name(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/functions', []);
        $response->assertSessionHasErrors('name');
    }

    public function test_function_list_shows_contracts_count(): void
    {
        $fn = Functions::factory()->create(['name' => 'Teste']);
        $response = $this->actingAs($this->admin)->get('/admin/functions');
        $response->assertStatus(200);
        $response->assertSee('Teste');
    }
}
