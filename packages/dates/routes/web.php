<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Dates\Http\Controllers\DateTypeController;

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
    Route::get('/date/types', [DateTypeController::class, 'index'])
        ->name(config('permission.route.client.date-type-index'));
    Route::post('/date/types', [DateTypeController::class, 'store'])
        ->name(config('permission.route.client.date-type-store'));
    Route::get('/date/types/{dateType}', [DateTypeController::class, 'show'])
        ->name(config('permission.route.client.date-type-show'));
    Route::put('/date/types/{dateType}', [DateTypeController::class, 'update'])
        ->name(config('permission.route.client.date-type-update'));
    Route::delete('/date/types/{dateType}', [DateTypeController::class, 'destroy'])
        ->name(config('permission.route.client.date-type-destroy'));
});
