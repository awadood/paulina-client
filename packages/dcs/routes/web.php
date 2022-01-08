<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Dcs\Http\Controllers\DocTypeController;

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
    Route::get('/document/types', [DocTypeController::class, 'index'])
        ->name(config('permission.route.client.document-type-index'));
    Route::post('/document/types', [DocTypeController::class, 'store'])
        ->name(config('permission.route.client.document-type-store'));
    Route::get('/document/types/{documentType}', [DocTypeController::class, 'show'])
        ->name(config('permission.route.client.document-type-show'));
    Route::put('/document/types/{documentType}', [DocTypeController::class, 'update'])
        ->name(config('permission.route.client.document-type-update'));
    Route::delete('/document/types/{documentType}', [DocTypeController::class, 'destroy'])
        ->name(config('permission.route.client.document-type-destroy'));
});
