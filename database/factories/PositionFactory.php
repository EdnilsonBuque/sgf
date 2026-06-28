<?php

namespace Database\Factories;

use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'name' => fake()->unique()->jobTitle(),
            'description' => fake()->sentence(),
            'base_salary' => fake()->numberBetween(50000, 500000),
        ];
    }
}
