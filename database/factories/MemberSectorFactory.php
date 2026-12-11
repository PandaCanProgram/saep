<?php

namespace Database\Factories;

use App\Models\MemberSector;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MemberSector> */
class MemberSectorFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return ['name' => fake()->unique()->word(), 'active_count' => fake()->numberBetween(0, 500), 'sort_order' => 0];
    }
}
