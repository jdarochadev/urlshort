<?php

namespace Database\Seeders;

use App\Models\Url;
use App\Services\Base62Service;
use Illuminate\Database\Seeder;

class UrlSeeder extends Seeder
{
    public function run(): void
    {
        $base62 = new Base62Service();

        $urls = [
            'https://www.google.com',
            'https://www.github.com',
            'https://www.stackoverflow.com',
            'https://www.laravel.com',
            'https://www.php.net',
        ];

        foreach ($urls as $index => $longUrl) {
            $url = Url::create(['long_url' => $longUrl]);
            $url->update(['short_code' => $base62->encode($url->id)]);
        }

        Url::factory()->count(10)->create()->each(function ($url) use ($base62) {
            $url->update(['short_code' => $base62->encode($url->id)]);
        });
    }
}
