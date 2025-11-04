<?php

namespace Tests\Feature;

use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class UrlControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_shorten_url(): void
    {
        $response = $this->postJson('/api/shorten', [
            'long_url' => 'https://www.example.com/very/long/url/path'
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure(['short_url', 'long_url']);
        $response->assertJson(['long_url' => 'https://www.example.com/very/long/url/path']);

        $this->assertDatabaseHas('urls', [
            'long_url' => 'https://www.example.com/very/long/url/path'
        ]);
    }

    public function test_validation_fails_for_invalid_url(): void
    {
        $response = $this->postJson('/api/shorten', [
            'long_url' => 'not-a-valid-url'
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['long_url']);
    }

    public function test_validation_fails_for_missing_url(): void
    {
        $response = $this->postJson('/api/shorten', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['long_url']);
    }

    public function test_validation_fails_for_url_exceeding_max_length(): void
    {
        $longUrl = 'https://www.example.com/' . str_repeat('a', 2050);

        $response = $this->postJson('/api/shorten', [
            'long_url' => $longUrl
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['long_url']);
    }

    public function test_returns_existing_short_code_for_duplicate_url(): void
    {
        $longUrl = 'https://www.example.com/duplicate';

        $response1 = $this->postJson('/api/shorten', ['long_url' => $longUrl]);
        $response2 = $this->postJson('/api/shorten', ['long_url' => $longUrl]);

        $response1->assertStatus(201);
        $response2->assertStatus(201);

        $this->assertEquals(
            $response1->json('short_url'),
            $response2->json('short_url')
        );

        $this->assertDatabaseCount('urls', 1);
    }

    public function test_redirect_to_long_url(): void
    {
        $url = Url::create([
            'long_url' => 'https://www.example.com/target',
            'short_code' => 'abc123'
        ]);

        $response = $this->get('/abc123');

        $response->assertStatus(301);
        $response->assertRedirect('https://www.example.com/target');
    }

    public function test_redirect_returns_404_for_non_existent_code(): void
    {
        $response = $this->get('/nonexistent');

        $response->assertStatus(404);
    }

    public function test_redirect_uses_cache(): void
    {
        Cache::shouldReceive('rememberForever')
            ->once()
            ->andReturn(null);

        $response = $this->get('/cached');

        $response->assertStatus(404);
    }
}
