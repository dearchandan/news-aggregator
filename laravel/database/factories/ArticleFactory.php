<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'external_id' => $this->faker->uuid(),
            'source' => $this->faker->randomElement(['newsapi', 'guardian', 'nytimes']),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'content' => $this->faker->paragraphs(3, true),
            'author' => $this->faker->name(),
            'category' => $this->faker->randomElement([
                'technology',
                'business',
                'sports',
                'entertainment',
                'health',
                'science',
            ]),
            'url' => $this->faker->url(),
            'image_url' => $this->faker->imageUrl(),
            'published_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}