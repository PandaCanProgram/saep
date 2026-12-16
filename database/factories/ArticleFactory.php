<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Article> */
class ArticleFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $title = fake()->sentence(7);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 999999),
            'excerpt' => fake()->paragraph(),
            'content' => implode("\n\n", fake()->paragraphs(5)),
            'category' => 'engineering',
            'author_name' => fake()->name(),
            'image' => 'images/above-the-clouds.jpg',
            'image_alt' => 'An aircraft wing above the clouds',
            'published_at' => null,
            'is_featured' => false,
            'is_demo' => false,
            'sort_order' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => ['published_at' => now()->subDay()]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => ['is_featured' => true]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => ['published_at' => now()->addDay()]);
    }
}
