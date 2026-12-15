<?php

namespace Database\Factories;

use App\Models\SubOrganization;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SubOrganization> */
class SubOrganizationFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return ['name' => fake()->unique()->company(), 'type' => 'Overseas organization', 'description' => fake()->paragraph(), 'preview_description' => null, 'social_links' => [], 'sort_order' => 0, 'is_visible' => true];
    }
}
