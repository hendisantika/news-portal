<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(8);
        $publishedAt = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(2),
            'body' => collect(range(1, 6))
                ->map(fn () => '<p>'.fake()->paragraph(5).'</p>')
                ->implode("\n"),
            'status' => Article::STATUS_PUBLISHED,
            'is_featured' => false,
            'views_count' => fake()->numberBetween(0, 5000),
            'seo_title' => null,
            'seo_description' => null,
            'published_at' => $publishedAt,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => Article::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'status' => Article::STATUS_SCHEDULED,
            'published_at' => fake()->dateTimeBetween('+1 day', '+1 month'),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
