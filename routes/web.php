<?php

declare(strict_types=1);

use App\Http\Controllers\ConfigController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| General Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/user', [UserController::class, 'profile'])->middleware('auth:sanctum');

Route::get('/genders', [ConfigController::class, 'genders']);
Route::post('/register/user', [UserController::class, 'register']);
