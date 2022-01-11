<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\User\Http\Controllers\RoleController;
use Paulina\User\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/user/roles', [RoleController::class, 'index'])
        ->name(config('permission.route.client.user-role-index'));
    Route::post('/user/roles', [RoleController::class, 'store'])
        ->name(config('permission.route.client.user-role-store'));
    Route::get('/user/roles/{role}', [RoleController::class, 'show'])
        ->name(config('permission.route.client.user-role-show'));
    Route::put('/user/roles/{role}', [RoleController::class, 'update'])
        ->name(config('permission.route.client.user-role-update'));
    Route::delete('/user/roles/{role}', [RoleController::class, 'destroy'])
        ->name(config('permission.route.client.user-role-destroy'));

    Route::get('/users', [UserController::class, 'index'])
        ->name(config('permission.route.client.user-index'));
    Route::post('/users/{employee}/{role}', [UserController::class, 'store'])
        ->name(config('permission.route.client.user-store'));
    Route::get('/users/{user}', [UserController::class, 'show'])
        ->name(config('permission.route.client.user-show'));
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name(config('permission.route.client.user-update'));
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name(config('permission.route.client.user-destroy'));
});
