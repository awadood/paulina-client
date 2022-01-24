<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Service\Http\Controllers\ServiceController;
use Paulina\Service\Http\Controllers\ServiceGroupController;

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
    Route::get('/service/groups', [ServiceGroupController::class, 'index'])
        ->name(config('permission.route.client.service-group-index'));
    Route::post('/service/groups', [ServiceGroupController::class, 'store'])
        ->name(config('permission.route.client.service-group-store'));
    Route::get('/service/groups/{serviceGroup}', [ServiceGroupController::class, 'show'])
        ->name(config('permission.route.client.service-group-show'));
    Route::put('/service/groups/{serviceGroup}', [ServiceGroupController::class, 'update'])
        ->name(config('permission.route.client.service-group-update'));
    Route::delete('/service/groups/{serviceGroup}', [ServiceGroupController::class, 'destroy'])
        ->name(config('permission.route.client.service-group-destroy'));

    Route::get('/services', [ServiceController::class, 'index'])
        ->name(config('permission.route.client.service-index'));
    Route::get('/services/search', [ServiceController::class, 'search'])
        ->name(config('permission.route.client.service-search'));
    Route::post('/services', [ServiceController::class, 'store'])
        ->name(config('permission.route.client.service-store'));
    Route::get('/services/{service}', [ServiceController::class, 'show'])
        ->name(config('permission.route.client.service-show'));
    Route::put('/services/{service}', [ServiceController::class, 'update'])
        ->name(config('permission.route.client.service-update'));
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])
        ->name(config('permission.route.client.service-destroy'));
});
