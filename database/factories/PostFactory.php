<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(),
            'slug' => fake()->unique()->slug(),
            'excerpt' => fake()->sentence(),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'published_at' => now(),
        ];
    }

    /**
     * A post that is not published yet.
     */
    public function draft(): static
    {
        return $this->state(fn () => ['published_at' => null]);
    }
}
