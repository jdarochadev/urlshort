<?php

namespace App\Repositories\Contracts;

use App\Models\Url;

interface UrlRepositoryInterface
{
    public function findByShortCode(string $code): ?Url;

    public function findByLongUrl(string $longUrl): ?Url;

    public function create(array $data): Url;

    public function update(int $id, array $data): Url;
}
