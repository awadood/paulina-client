<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Promotion\Http\Controllers\CouponController;
use Paulina\Promotion\Http\Controllers\PromotionController;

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

Route::get('/promotions', [PromotionController::class, 'index'])
    ->name(config('permission.route.client.promotion-index'));
Route::post('/promotions', [PromotionController::class, 'store'])
    ->name(config('permission.route.client.promotion-store'));
Route::get('/promotions/{promotion}', [PromotionController::class, 'show'])
    ->name(config('permission.route.client.promotion-show'));
Route::put('/promotions/{promotion}', [PromotionController::class, 'update'])
    ->name(config('permission.route.client.promotion-update'));
Route::patch('/promotions/{promotion}', [PromotionController::class, 'updatePatch'])
    ->name(config('permission.route.client.promotion-update'));
Route::delete('/promotions/{promotion}', [PromotionController::class, 'destroy'])
    ->name(config('permission.route.client.promotion-destroy'));

Route::get('/coupons', [CouponController::class, 'index'])
    ->name(config('permission.route.client.coupon-index'));
Route::post('/coupons', [CouponController::class, 'store'])
    ->name(config('permission.route.client.coupon-store'));
Route::get('/coupons/{coupon}', [CouponController::class, 'show'])
    ->name(config('permission.route.client.coupon-show'));
Route::put('/coupons/{coupon}', [CouponController::class, 'update'])
    ->name(config('permission.route.client.coupon-update'));
Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])
    ->name(config('permission.route.client.coupon-destroy'));
