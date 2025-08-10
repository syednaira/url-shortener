<?php

use App\Http\Controllers\UrlShortenerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UrlShortenerController::class, 'index'])->name('home');
Route::post('/shorten', [UrlShortenerController::class, 'store'])->name('shorten');
Route::get('/{code}', [UrlShortenerController::class, 'redirect'])->name('redirect');
