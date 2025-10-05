<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_articles(): void
    {
        Article::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/articles');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => [
                             'id',
                             'title',
                             'source',
                             'published_at',
                         ]
                     ],
                     'meta' => [
                         'current_page',
                         'last_page',
                         'total',
                     ]
                 ]);
    }

    public function test_can_filter_articles_by_source(): void
    {
        Article::factory()->create(['source' => 'newsapi']);
        Article::factory()->create(['source' => 'guardian']);

        $response = $this->getJson('/api/v1/articles?sources[]=newsapi');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals('newsapi', $data[0]['source']);
    }

    public function test_can_filter_articles_by_date_range(): void
    {
        Article::factory()->create([
            'published_at' => '2024-01-01',
        ]);
        Article::factory()->create([
            'published_at' => '2024-06-01',
        ]);

        $response = $this->getJson('/api/v1/articles?from=2024-05-01&to=2024-12-31');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_can_search_articles(): void
    {
        Article::factory()->create(['title' => 'Laravel News']);
        Article::factory()->create(['title' => 'PHP Updates']);

        $response = $this->getJson('/api/v1/articles/search?search=Laravel');

        $response->assertStatus(200);
    }

    public function test_can_get_metadata(): void
    {
        Article::factory()->create(['source' => 'newsapi', 'category' => 'tech']);

        $response = $this->getJson('/api/v1/articles/metadata');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'sources',
                         'categories',
                         'authors',
                     ]
                 ]);
    }

    public function test_can_get_personalized_articles(): void
    {
        $user = User::factory()->create();
        
        UserPreference::create([
            'user_id' => $user->id,
            'preferred_sources' => ['newsapi'],
            'preferred_categories' => ['technology'],
        ]);

        Article::factory()->create([
            'source' => 'newsapi',
            'category' => 'technology',
        ]);

        $response = $this->actingAs($user)
                         ->getJson('/api/v1/articles/personalized');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }

    public function test_unauthorized_user_cannot_access_personalized_articles(): void
    {
        $response = $this->getJson('/api/v1/articles/personalized');

        $response->assertStatus(401);
    }
}