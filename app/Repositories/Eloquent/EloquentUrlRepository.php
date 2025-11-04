<?php

namespace App\Repositories\Eloquent;

use App\Models\Url;
use App\Repositories\Contracts\UrlRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class EloquentUrlRepository implements UrlRepositoryInterface
{
    public function __construct(private Url $model)
    {
    }

    public function findByShortCode(string $code): ?Url
    {
        return Cache::rememberForever("url_code_{$code}", function () use ($code) {
            return $this->model->where('short_code', $code)->first();
        });
    }

    public function findByLongUrl(string $longUrl): ?Url
    {
        return $this->model->where('long_url', $longUrl)->first();
    }

    public function create(array $data): Url
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Url
    {
        $url = $this->model->findOrFail($id);
        $url->update($data);
        return $url;
    }
}
