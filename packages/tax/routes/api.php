<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Tax\Http\Controllers\TaxController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/tax/classes', [TaxController::class, 'listTaxClasses'])
    ->name(config('permission.route.client.tax-index'));

Route::get('/taxes', [TaxController::class, 'index'])
    ->name(config('permission.route.client.tax-index'));
Route::post('/taxes', [TaxController::class, 'store'])
    ->name(config('permission.route.client.tax-store'));
Route::get('/taxes/{tax}', [TaxController::class, 'show'])
    ->name(config('permission.route.client.tax-show'));
Route::put('/taxes/{tax}', [TaxController::class, 'update'])
    ->name(config('permission.route.client.tax-update'));
Route::delete('/taxes/{tax}', [TaxController::class, 'destroy'])
    ->name(config('permission.route.client.tax-destroy'));
