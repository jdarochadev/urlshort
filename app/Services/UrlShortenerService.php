<?php

namespace App\Services;

use App\Models\Url;
use App\Repositories\Contracts\UrlRepositoryInterface;

class UrlShortenerService
{
    public function __construct(
        private UrlRepositoryInterface $repository,
        private Base62Service $base62
    ) {
    }

    public function shorten(string $longUrl): Url
    {
        $existingUrl = $this->repository->findByLongUrl($longUrl);

        if ($existingUrl) {
            return $existingUrl;
        }

        $url = $this->repository->create(['long_url' => $longUrl]);

        $code = $this->base62->encode($url->id);

        return $this->repository->update($url->id, ['short_code' => $code]);
    }
}
