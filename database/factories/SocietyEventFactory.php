<?php

namespace Database\Factories;

use App\Models\SocietyEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SocietyEvent> */
class SocietyEventFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'slug' => fake()->unique()->slug(5),
            'summary' => fake()->paragraph(),
            'description' => fake()->paragraphs(3, true),
            'format' => 'Forum',
            'location' => 'To be announced',
            'starts_at' => now()->addWeek(),
            'ends_at' => now()->addWeek()->addHours(2),
            'published_at' => null,
            'is_demo' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => ['published_at' => now()->subDay()]);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes): array => ['starts_at' => now()->subWeek(), 'ends_at' => now()->subWeek()->addHours(2)]);
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes): array => ['starts_at' => now()->subHour(), 'ends_at' => now()->addHour()]);
    }
}
