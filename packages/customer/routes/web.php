<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Customer\Http\Controllers\CustomerController;
use Paulina\Customer\Http\Controllers\CustomerGroupController;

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
    Route::get('/customer/groups', [CustomerGroupController::class, 'index'])
        ->name(config('permission.route.client.customer-group-index'));
    Route::post('/customer/groups', [CustomerGroupController::class, 'store'])
        ->name(config('permission.route.client.customer-group-store'));
    Route::get('/customer/groups/{customerGroup}', [CustomerGroupController::class, 'show'])
        ->name(config('permission.route.client.customer-group-show'));
    Route::put('/customer/groups/{customerGroup}', [CustomerGroupController::class, 'update'])
        ->name(config('permission.route.client.customer-group-update'));
    Route::delete('/customer/groups/{customerGroup}', [CustomerGroupController::class, 'destroy'])
        ->name(config('permission.route.client.customer-group-destroy'));

    Route::get('/customers', [CustomerController::class, 'index'])
        ->name(config('permission.route.client.customer-index'));
    Route::get('/customers/search', [CustomerController::class, 'search'])
        ->name(config('permission.route.client.customer-search'));
    Route::post('/customers', [CustomerController::class, 'store'])
        ->name(config('permission.route.client.customer-store'));
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
        ->name(config('permission.route.client.customer-show'));
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->name(config('permission.route.client.customer-update'));
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->name(config('permission.route.client.customer-destroy'));
});
