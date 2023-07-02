<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| General Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/fetch/csrf', [\App\Http\Controllers\ConfigController::class, 'fetchCsrf']);
Route::get('/genders', [\App\Http\Controllers\ConfigController::class, 'genders']);
Route::post('/register/user', [\App\Http\Controllers\UserController::class, 'register']);
