<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('{code}', [ShortUrlController::class, 'redirect']);
Route::post('error', [ShortUrlController::class, 'errorPage']);
