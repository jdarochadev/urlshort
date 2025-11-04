<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShortenUrlRequest;
use App\Http\Resources\UrlResource;
use App\Repositories\Contracts\UrlRepositoryInterface;
use App\Services\UrlShortenerService;

class UrlController extends Controller
{
    public function store(ShortenUrlRequest $request, UrlShortenerService $service)
    {
        $url = $service->shorten($request->validated('long_url'));

        return (new UrlResource($url))->response()->setStatusCode(201);
    }

    public function redirect(string $code, UrlRepositoryInterface $repository)
    {
        $url = $repository->findByShortCode($code);

        if (!$url) {
            abort(404);
        }

        return redirect()->away($url->long_url, 301);
    }
}
