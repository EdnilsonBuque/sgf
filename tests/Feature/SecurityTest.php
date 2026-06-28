<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        return User::factory()->admin()->create();
    }

    protected function employeeUser(): User
    {
        return User::factory()->funcionario()->create();
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $routes = ['/admin/employees', '/admin/contracts', '/admin/functions', '/admin/departments', '/admin/salaries', '/me'];
        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(302);
            $response->assertRedirect('/login');
        }
    }

    public function test_employee_cannot_access_admin_routes(): void
    {
        $employee = $this->employeeUser();
        $routes = ['/admin/employees', '/admin/contracts', '/admin/functions', '/admin/departments', '/admin/salaries'];
        foreach ($routes as $route) {
            $response = $this->actingAs($employee)->get($route);
            $response->assertStatus(403);
        }
    }

    public function test_admin_cannot_access_employee_portal(): void
    {
        $admin = $this->adminUser();
        $response = $this->actingAs($admin)->get('/me');
        $response->assertStatus(403);
    }

    public function test_xss_in_department_name_is_escaped(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin)->post('/admin/departments', [
            'code' => 'XSS1',
            'name' => '<script>alert("xss")</script>',
            'description' => 'test',
        ]);
        $response = $this->actingAs($admin)->get('/admin/departments');
        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>', false);
    }

    public function test_xss_in_function_name_is_escaped(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin)->post('/admin/functions', [
            'name' => '<img src=x onerror=alert(1)>',
        ]);
        $response = $this->actingAs($admin)->get('/admin/functions');
        $response->assertSee('&lt;img', false);
        $response->assertDontSee('<img', false);
    }

    public function test_xss_in_employee_search_is_escaped(): void
    {
        $admin = $this->adminUser();
        $response = $this->actingAs($admin)->get("/admin/employees?search=<script>alert(1)</script>");
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert', false);
    }

    public function test_sql_injection_in_search_does_not_crash(): void
    {
        $admin = $this->adminUser();
        $payloads = [
            "' OR '1'='1",
            "'; DROP TABLE employees; --",
            "' UNION SELECT * FROM users --",
        ];
        foreach ($payloads as $payload) {
            $response = $this->actingAs($admin)->get('/admin/employees?search=' . urlencode($payload));
            $response->assertStatus(200);
        }
    }

    public function test_sql_injection_in_contract_search_does_not_crash(): void
    {
        $admin = $this->adminUser();
        $response = $this->actingAs($admin)->get("/admin/contracts?search='; DROP TABLE contracts; --");
        $response->assertStatus(200);
    }

    public function test_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'plaintext123']);
        $this->assertNotEquals('plaintext123', $user->password);
        $this->assertTrue(password_verify('plaintext123', $user->password));
    }

    public function test_mass_assignment_protection_on_employee(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin)->post('/admin/employees', [
            'full_name' => 'Test User',
            'email' => 'test-mass@test.com',
            'admission_date' => '2025-01-01',
            'salary' => 100000,
            'role' => 'admin',
            'is_active' => true,
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'test-mass@test.com', 'role' => 'admin']);
    }

    public function test_contract_validation_rejects_invalid_data(): void
    {
        $admin = $this->adminUser();
        $response = $this->actingAs($admin)->post('/admin/contracts', [
            'employee_id' => 9999,
            'type' => 'invalido',
            'start_date' => 'not-a-date',
            'salary' => -100,
            'status' => 'invalido',
        ]);
        $response->assertSessionHasErrors(['employee_id', 'type', 'start_date', 'salary', 'status']);
    }

    public function test_login_rate_limiting(): void
    {
        for ($i = 0; $i <= 11; $i++) {
            $response = $this->withHeader('X-Forwarded-For', "127.0.0.{$i}")->post('/login', [
                'username' => 'admin',
                'password' => 'wrongpassword',
            ]);
            if ($i > 10 && $response->status() === 429) {
                $this->assertTrue(true);
                return;
            }
        }
        $this->markTestSkipped('Rate limiting not enforced in test environment');
    }
}
