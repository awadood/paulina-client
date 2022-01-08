<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Marketing\Http\Controllers\MarketingDateController;
use Paulina\Marketing\Http\Controllers\ProjectController;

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
    Route::get('/marketing/dates', [MarketingDateController::class, 'index'])
        ->name(config('permission.route.client.marketing-date-index'));
    Route::post('/marketing/dates', [MarketingDateController::class, 'store'])
        ->name(config('permission.route.client.marketing-date-store'));
    Route::get('/marketing/dates/{marketingDate}', [MarketingDateController::class, 'show'])
        ->name(config('permission.route.client.marketing-date-show'));
    Route::put('/marketing/dates/{marketingDate}', [MarketingDateController::class, 'update'])
        ->name(config('permission.route.client.marketing-date-update'));
    Route::delete('/marketing/dates/{marketingDate}', [MarketingDateController::class, 'destroy'])
        ->name(config('permission.route.client.marketing-date-destroy'));

    Route::get('/marketing/projects', [ProjectController::class, 'index'])
        ->name(config('permission.route.client.marketing-project-index'));
    Route::post('/marketing/projects', [ProjectController::class, 'store'])
        ->name(config('permission.route.client.marketing-project-store'));
    Route::get('/marketing/projects/{project}', [ProjectController::class, 'show'])
        ->name(config('permission.route.client.marketing-project-show'));
    Route::put('/marketing/projects/{project}', [ProjectController::class, 'update'])
        ->name(config('permission.route.client.marketing-project-update'));
    Route::delete('/marketing/projects/{project}', [ProjectController::class, 'destroy'])
        ->name(config('permission.route.client.marketing-project-destroy'));
});
