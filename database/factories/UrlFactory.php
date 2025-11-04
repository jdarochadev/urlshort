<?php

namespace Database\Factories;

use App\Models\Url;
use App\Services\Base62Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class UrlFactory extends Factory
{
    protected $model = Url::class;

    public function definition(): array
    {
        return [
            'long_url' => $this->faker->url(),
            'short_code' => null,
        ];
    }

    public function withShortCode(): static
    {
        return $this->state(function (array $attributes) {
            $base62 = new Base62Service();
            return [
                'short_code' => $base62->encode($this->faker->unique()->numberBetween(1, 999999)),
            ];
        });
    }
}
