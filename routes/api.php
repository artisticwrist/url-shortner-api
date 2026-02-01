<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/shorten', [ShortUrlController::class, 'store']);

Route::put('/short-url/{code}', [ShortUrlController::class, 'update']);

