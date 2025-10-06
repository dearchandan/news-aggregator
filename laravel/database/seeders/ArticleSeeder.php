<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'technology',
            'business',
            'sports',
            'entertainment',
            'health',
            'science',
        ];

        $sources = ['newsapi', 'guardian', 'nytimes'];

        // Create 100 sample articles
        foreach (range(1, 100) as $index) {
            Article::create([
                'external_id' => 'sample-' . uniqid(),
                'source' => $sources[array_rand($sources)],
                'title' => $this->generateTitle($categories),
                'description' => fake()->paragraph(),
                'content' => fake()->paragraphs(5, true),
                'author' => fake()->name(),
                'category' => $categories[array_rand($categories)],
                'url' => fake()->url(),
                'image_url' => fake()->imageUrl(640, 480, 'news'),
                'published_at' => fake()->dateTimeBetween('-30 days', 'now'),
            ]);
        }
    }

    private function generateTitle(array $categories): string
    {
        $templates = [
            'Breaking: %s Industry Faces Major Changes',
            'New Study Reveals Important %s Findings',
            'Experts Predict Future of %s in 2025',
            'Major %s Announcement Shakes Industry',
            'How %s is Transforming Our World',
            'The Future of %s: What You Need to Know',
            'Top 10 %s Trends to Watch This Year',
            'Understanding the Impact of %s Today',
        ];

        $template = $templates[array_rand($templates)];
        $category = ucfirst($categories[array_rand($categories)]);

        return sprintf($template, $category);
    }
}