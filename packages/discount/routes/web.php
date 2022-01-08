<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Discount\Http\Controllers\DiscountController;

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
    Route::get('/discounts', [DiscountController::class, 'index'])
        ->name(config('permission.route.client.discount-index'));
    Route::post('/discounts', [DiscountController::class, 'store'])
        ->name(config('permission.route.client.discount-store'));
    Route::get('/discounts/{discount}', [DiscountController::class, 'show'])
        ->name(config('permission.route.client.discount-show'));
    Route::put('/discounts/{discount}', [DiscountController::class, 'update'])
        ->name(config('permission.route.client.discount-update'));
    Route::delete('/discounts/{discount}', [DiscountController::class, 'destroy'])
        ->name(config('permission.route.client.discount-destroy'));
});
