<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Schedule\Http\Controllers\WorkScheduleController;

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
    Route::middleware(['web', 'auth'])->group(function () {
        Route::get('/schedules', [WorkScheduleController::class, 'index'])
            ->name(config('permission.route.client.schedule-index'));
        Route::get('/schedules/date', [WorkScheduleController::class, 'findScheduleByDate'])
            ->name(config('permission.route.client.schedule-find'));
        Route::post('/schedules', [WorkScheduleController::class, 'store'])
            ->name(config('permission.route.client.schedule-store'));
        Route::get('/schedules/{schedule}', [WorkScheduleController::class, 'show'])
            ->name(config('permission.route.client.schedule-show'));
        Route::put('/schedules/{schedule}', [WorkScheduleController::class, 'update'])
            ->name(config('permission.route.client.schedule-update'));
        Route::delete('/schedules/{schedule}', [WorkScheduleController::class, 'destroySchedule'])
            ->name(config('permission.route.client.schedule-destroy'));

        Route::get('/schedules/hours/timeline', [WorkScheduleController::class, 'timeline'])
            ->name(config('permission.route.client.schedule-hour-timeline'));
    });
});
