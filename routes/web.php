<?php

use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;

Route::get('/{code}', [UrlController::class, 'redirect']);
