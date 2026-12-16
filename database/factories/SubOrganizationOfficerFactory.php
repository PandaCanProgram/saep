<?php

namespace Database\Factories;

use App\Models\SubOrganization;
use App\Models\SubOrganizationOfficer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SubOrganizationOfficer> */
class SubOrganizationOfficerFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return ['sub_organization_id' => SubOrganization::factory(), 'name' => fake()->name(), 'role' => 'President', 'term_start' => null, 'term_end' => null, 'image' => null, 'sort_order' => 0, 'is_visible' => true];
    }
}
