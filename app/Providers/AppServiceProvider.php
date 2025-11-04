<?php

namespace App\Providers;

use App\Repositories\Contracts\UrlRepositoryInterface;
use App\Repositories\Eloquent\EloquentUrlRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UrlRepositoryInterface::class, EloquentUrlRepository::class);
    }

    public function boot(): void
    {
    }
}
