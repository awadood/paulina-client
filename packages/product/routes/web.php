<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Product\Http\Controllers\ProductController;
use Paulina\Product\Http\Controllers\ProductGroupController;
use Paulina\Product\Http\Controllers\StockController;
use Paulina\Product\Http\Controllers\StockItemController;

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
    Route::get('/product/groups', [ProductGroupController::class, 'index'])
        ->name(config('permission.route.client.product-group-index'));
    Route::post('/product/groups', [ProductGroupController::class, 'store'])
        ->name(config('permission.route.client.product-group-store'));
    Route::get('/product/groups/{productGroup}', [ProductGroupController::class, 'show'])
        ->name(config('permission.route.client.product-group-show'));
    Route::put('/product/groups/{productGroup}', [ProductGroupController::class, 'update'])
        ->name(config('permission.route.client.product-group-update'));
    Route::delete('/product/groups/{productGroup}', [ProductGroupController::class, 'destroy'])
        ->name(config('permission.route.client.product-group-destroy'));

    Route::get('/products', [ProductController::class, 'index'])
        ->name(config('permission.route.client.product-index'));
    Route::post('/products', [ProductController::class, 'store'])
        ->name(config('permission.route.client.product-store'));
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name(config('permission.route.client.product-show'));
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name(config('permission.route.client.product-update'));
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name(config('permission.route.client.product-destroy'));

    Route::get('/stocks', [StockController::class, 'index'])
        ->name(config('permission.route.client.stock-index'));
    Route::post('/stocks', [StockController::class, 'store'])
        ->name(config('permission.route.client.stock-store'));
    Route::get('/stocks/{stock}', [StockController::class, 'show'])
        ->name(config('permission.route.client.stock-show'));
    Route::put('/stocks/{stock}', [StockController::class, 'update'])
        ->name(config('permission.route.client.stock-update'));
    Route::delete('/stocks/{stock}', [StockController::class, 'destroy'])
        ->name(config('permission.route.client.stock-destroy'));

    Route::get('/stock/items', [StockItemController::class, 'index'])
        ->name(config('permission.route.client.stock-item-index'));
    Route::post('/stock/items', [StockItemController::class, 'store'])
        ->name(config('permission.route.client.stock-item-store'));
    Route::get('/stock/items/{stockItem}', [StockItemController::class, 'show'])
        ->name(config('permission.route.client.stock-item-show'));
    Route::put('/stock/items/{stockItem}', [StockItemController::class, 'update'])
        ->name(config('permission.route.client.stock-item-update'));
    Route::delete('/stock/items/{stockItem}', [StockItemController::class, 'destroy'])
        ->name(config('permission.route.client.stock-item-destroy'));
});
