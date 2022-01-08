<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Appointment\Http\Controllers\AppointmentController;
use Paulina\Appointment\Http\Controllers\BillController;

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
    Route::get('/appointments', [AppointmentController::class, 'agenda'])
        ->name(config('permission.route.client.appointment-agenda'));
    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name(config('permission.route.client.appointment-store'));
    Route::post('/appointments/service/status/{service}', [AppointmentController::class, 'changeServiceStatus'])
        ->name(config('permission.route.client.change-service-status'));
    Route::post('/appointments/payment/status/{service}', [AppointmentController::class, 'changePaymentStatus'])
        ->name(config('permission.route.client.change-payment-status'));
    Route::post('/appointments/service/specialist/{service}', [AppointmentController::class, 'changeSpecialist'])
        ->name(config('permission.route.client.change-specialist'));
    Route::post('/appointments/service/time/{service}', [AppointmentController::class, 'changeAppointmentTime'])
        ->name(config('permission.route.client.change-appointment-time'));

    Route::post('/appointments/create/bill/{appointment}', [BillController::class, 'createBill'])
        ->name(config('permission.route.client.create-bill'));
});
