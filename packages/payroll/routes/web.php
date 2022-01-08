<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Payroll\Http\Controllers\SalaryAllowanceController;
use Paulina\Payroll\Http\Controllers\SalaryBonusController;
use Paulina\Payroll\Http\Controllers\SalaryDeductionController;
use Paulina\Payroll\Http\Controllers\SalaryIncrementController;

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
    Route::get('/salary/allowances', [SalaryAllowanceController::class, 'index'])
        ->name(config('permission.route.client.salary-allowance-index'));
    Route::post('/salary/allowances', [SalaryAllowanceController::class, 'store'])
        ->name(config('permission.route.client.salary-allowance-store'));
    Route::get('/salary/allowances/{salaryAllowance}', [SalaryAllowanceController::class, 'show'])
        ->name(config('permission.route.client.salary-allowance-show'));
    Route::put('/salary/allowances/{salaryAllowance}', [SalaryAllowanceController::class, 'update'])
        ->name(config('permission.route.client.salary-allowance-update'));
    Route::delete('/salary/allowances/{salaryAllowance}', [SalaryAllowanceController::class, 'destroy'])
        ->name(config('permission.route.client.salary-allowance-destroy'));

    Route::get('/salary/bonuses', [SalaryBonusController::class, 'index'])
        ->name(config('permission.route.client.salary-bonus-index'));
    Route::post('/salary/bonuses', [SalaryBonusController::class, 'store'])
        ->name(config('permission.route.client.salary-bonus-store'));
    Route::get('/salary/bonuses/{salaryBonus}', [SalaryBonusController::class, 'show'])
        ->name(config('permission.route.client.salary-bonus-show'));
    Route::put('/salary/bonuses/{salaryBonus}', [SalaryBonusController::class, 'update'])
        ->name(config('permission.route.client.salary-bonus-update'));
    Route::delete('/salary/bonuses/{salaryBonus}', [SalaryBonusController::class, 'destroy'])
        ->name(config('permission.route.client.salary-bonus-destroy'));

    Route::get('/salary/deductions', [SalaryDeductionController::class, 'index'])
        ->name(config('permission.route.client.salary-deduction-index'));
    Route::post('/salary/deductions', [SalaryDeductionController::class, 'store'])
        ->name(config('permission.route.client.salary-deduction-store'));
    Route::get('/salary/deductions/{salaryDeduction}', [SalaryDeductionController::class, 'show'])
        ->name(config('permission.route.client.salary-deduction-show'));
    Route::put('/salary/deductions/{salaryDeduction}', [SalaryDeductionController::class, 'update'])
        ->name(config('permission.route.client.salary-deduction-update'));
    Route::delete('/salary/deductions/{salaryDeduction}', [SalaryDeductionController::class, 'destroy'])
        ->name(config('permission.route.client.salary-deduction-destroy'));

    Route::get('/salary/increments', [SalaryIncrementController::class, 'index'])
        ->name(config('permission.route.client.salary-increment-index'));
    Route::post('/salary/increments', [SalaryIncrementController::class, 'store'])
        ->name(config('permission.route.client.salary-increment-store'));
    Route::get('/salary/increments/{salaryIncrement}', [SalaryIncrementController::class, 'show'])
        ->name(config('permission.route.client.salary-increment-show'));
    Route::put('/salary/increments/{salaryIncrement}', [SalaryIncrementController::class, 'update'])
        ->name(config('permission.route.client.salary-increment-update'));
    Route::delete('/salary/increments/{salaryIncrement}', [SalaryIncrementController::class, 'destroy'])
        ->name(config('permission.route.client.salary-increment-destroy'));
});
