<?php

namespace Database\Factories;

use App\Models\Officer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Officer> */
class OfficerFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return ['name' => fake()->name(), 'role' => 'Director', 'term_start' => 2024, 'term_end' => 2027, 'sort_order' => 0, 'is_visible' => true];
    }
}
