<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Expense\Http\Controllers\ExpenseController;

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
    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->name(config('permission.route.client.expense-index'));
    Route::post('/expenses', [ExpenseController::class, 'store'])
        ->name(config('permission.route.client.expense-store'));
    Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])
        ->name(config('permission.route.client.expense-show'));
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
        ->name(config('permission.route.client.expense-update'));
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
        ->name(config('permission.route.client.expense-destroy'));
});
