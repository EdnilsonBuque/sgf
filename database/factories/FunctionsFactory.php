<?php

namespace Database\Factories;

use App\Models\Functions;
use Illuminate\Database\Eloquent\Factories\Factory;

class FunctionsFactory extends Factory
{
    protected $model = Functions::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'description' => fake()->optional()->sentence(),
        ];
    }
}
