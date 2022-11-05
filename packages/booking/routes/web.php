<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Booking\Http\Controllers\BookingController;
use Paulina\Booking\Http\Controllers\BillController;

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

    Route::get('/bookings', [BookingController::class, 'agenda'])
        ->name(config('permission.route.client.booking-agenda'));

    Route::post('/bookings', [BookingController::class, 'store'])
        ->name(config('permission.route.client.booking-service-store'));

    Route::put('/bookings/{booking}', [BookingController::class, 'update'])
        ->name(config('permission.route.client.booking-service-update'));

    Route::put('/bookings/service/status/{service}', [BookingController::class, 'changeServiceStatus'])
        ->name(config('permission.route.client.change-service-status'));

    Route::post('/bookings/payment/status/{service}', [BookingController::class, 'changePaymentStatus'])
        ->name(config('permission.route.client.change-payment-status'));

    Route::post('/bookings/service/specialist/{service}', [BookingController::class, 'changeSpecialist'])
        ->name(config('permission.route.client.change-specialist'));

    Route::post('/bookings/service/time/{service}', [BookingController::class, 'changeBookingTime'])
        ->name(config('permission.route.client.change-booking-time'));

    Route::post('/bookings/create/bill/{booking}', [BillController::class, 'createBill'])
        ->name(config('permission.route.client.create-bill'));

    //Note: It could be used for testing.
    Route::post('/bookings/with/services', [BookingController::class, 'createBooking'])
        ->name(config('permission.route.client.booking-store'));
});
