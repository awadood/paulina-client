<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoreConfigDataController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ImportantDateController;
use App\Http\Controllers\LegalDateController;

/*
|--------------------------------------------------------------------------
| General Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/fetch/csrf', [\App\Http\Controllers\ConfigController::class, 'fetchCsrf']);
Route::get('/genders', [\App\Http\Controllers\ConfigController::class, 'genders']);
Route::post('/register/user', [\App\Http\Controllers\UserController::class, 'register']);

/*
|--------------------------------------------------------------------------
| System Settings Routes
|--------------------------------------------------------------------------
|
*/
Route::middleware(['web', 'auth', 'role:super-admin|client'])->group(function () {
    Route::post('/update/currency', [CoreConfigDataController::class, 'updateCurrency'])
        ->name(config('permission.route.update-currency'));
    Route::post('/update/fiscal/year/month', [CoreConfigDataController::class, 'updateFiscalYearMonth'])
        ->name(config('permission.route.update-fiscal-year-month'));
    Route::post('/update/month/closing/date', [CoreConfigDataController::class, 'updateMonthClosingDate'])
        ->name(config('permission.route.update-month-closing-date'));
    Route::post('/update/time/slot/length', [CoreConfigDataController::class, 'updateTimeSlotLength'])
        ->name(config('permission.route.update-time-slot-length'));
    Route::post('/update/time/zone', [CoreConfigDataController::class, 'updateTimeZone'])
        ->name(config('permission.route.update-time-zone'));
    Route::post('/update/color/code', [CoreConfigDataController::class, 'updateColorCode'])
        ->name(config('permission.route.update-color-code'));
    Route::post('/update/span/rate/cc', [CoreConfigDataController::class, 'updateDeductionRateOfCreditCard'])
        ->name(config('permission.route.update-span-rate-cc'));
    Route::post('/update/span/rate/dc', [CoreConfigDataController::class, 'updateDeductionRateOfDebitCard'])
        ->name(config('permission.route.update-span-rate-dc'));
    Route::post('/update/gst/rate', [CoreConfigDataController::class, 'updateGstRate'])
        ->name(config('permission.route.update-gst-rate'));
    Route::post('/update/vat/rate', [CoreConfigDataController::class, 'updateVatRate'])
        ->name(config('permission.route.update-vat-rate'));

    Route::get('/client/branches', [ClientController::class, 'index'])
        ->name(config('permission.route.client-branch-index'));
    Route::post('/client/branches', [ClientController::class, 'store'])
        ->name(config('permission.route.client-branch-store'));
    Route::get('/client/branches/{clientBranch}', [ClientController::class, 'show'])
        ->name(config('permission.route.client-branch-show'));
    Route::put('/client/branches/{clientBranch}', [ClientController::class, 'update'])
        ->name(config('permission.route.client-branch-update'));
    Route::delete('/client/branches/{clientBranch}', [ClientController::class, 'destroy'])
        ->name(config('permission.route.client-branch-destroy'));

    Route::get('/important/dates', [ImportantDateController::class, 'index'])
        ->name(config('permission.route.important-date-index'));
    Route::post('/important/dates', [ImportantDateController::class, 'store'])
        ->name(config('permission.route.important-date-store'));
    Route::get('/important/dates/{importantDate}', [ImportantDateController::class, 'show'])
        ->name(config('permission.route.important-date-show'));
    Route::put('/important/dates/{importantDate}', [ImportantDateController::class, 'update'])
        ->name(config('permission.route.important-date-update'));
    Route::delete('/important/dates/{importantDate}', [ImportantDateController::class, 'destroy'])
        ->name(config('permission.route.important-date-destroy'));

    Route::get('/legal/dates', [LegalDateController::class, 'index'])
        ->name(config('permission.route.legal-date-index'));
    Route::post('/legal/dates', [LegalDateController::class, 'store'])
        ->name(config('permission.route.legal-date-store'));
    Route::get('/legal/dates/{legalDate}', [LegalDateController::class, 'show'])
        ->name(config('permission.route.legal-date-show'));
    Route::put('/legal/dates/{legalDate}', [LegalDateController::class, 'update'])
        ->name(config('permission.route.legal-date-update'));
    Route::delete('/legal/dates/{legalDate}', [LegalDateController::class, 'destroy'])
        ->name(config('permission.route.legal-date-destroy'));
});
