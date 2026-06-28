<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'type' => fake()->randomElement(['efectivo', 'prazo_determinado', 'estagio']),
            'start_date' => fake()->date(),
            'end_date' => fake()->optional(0.3)->date(),
            'salary' => fake()->numberBetween(50000, 500000),
            'status' => fake()->randomElement(['activo', 'expirado', 'rescindido']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
