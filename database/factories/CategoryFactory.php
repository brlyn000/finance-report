<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'type' => $this->faker->randomElement(['income', 'expense']),
            'icon' => 'fas fa-' . $this->faker->word(),
            'description' => $this->faker->sentence(),
        ];
    }
}