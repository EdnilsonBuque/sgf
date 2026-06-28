<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'username'          => 'user-' . fake()->unique()->numberBetween(1, 99999),
            'email'             => fake()->unique()->safeEmail(),
            'password'          => 'password123',
            'role'              => 'funcionario',
            'must_change_password' => false,
            'is_active'         => true,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn(array $a) => ['role' => 'admin']);
    }

    public function funcionario(): static
    {
        return $this->state(fn(array $a) => ['role' => 'funcionario']);
    }
}
