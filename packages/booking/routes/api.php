<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Booking\Http\Controllers\BookingController;
use Paulina\Booking\Http\Controllers\BillController;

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

/*
|--------------------------------------------------------------------------
| Bookings
|--------------------------------------------------------------------------
*/

Route::get('/bookings', [BookingController::class, 'agenda'])
    ->name(config('permission.route.client.booking-agenda'));

Route::post('/bookings', [BookingController::class, 'store'])
    ->name(config('permission.route.client.booking-store'));

Route::get('/bookings/{booking}', [BookingController::class, 'show'])
    ->name(config('permission.route.client.booking-show'));

Route::put('/bookings/{booking}', [BookingController::class, 'update'])
    ->name(config('permission.route.client.booking-update'));

Route::put('/bookings/timeslot/specialist/{booking}', [BookingController::class, 'updateTimeSlotAndEmployee'])
    ->name(config('permission.route.client.change-specialist-time'));

Route::put('/bookings/state/{booking}', [BookingController::class, 'updateBookingState'])
    ->name(config('permission.route.client.change-booking-state'));

Route::put('/bookings/payment/status/{booking}', [BookingController::class, 'updatePaymentStatus'])
    ->name(config('permission.route.client.change-payment-status'));

/*
|--------------------------------------------------------------------------
| Billing
|--------------------------------------------------------------------------
*/

Route::get('/bills/open', [BillController::class, 'indexOpen'])
    ->name(config('permission.route.client.bill-open-bills'));

Route::get('/bills/canceled', [BillController::class, 'indexCanceled'])
    ->name(config('permission.route.client.bill-canceled-bills'));

Route::get('/bills/recent', [BillController::class, 'indexRecent'])
    ->name(config('permission.route.client.bill-recent-bills'));

Route::get('/bills/billables/{agendaDate}/{customerId}', [BillController::class, 'showBillableBookings'])
    ->name(config('permission.route.client.bill-show-billables'));

Route::post('/bills/calc/promotion', [BillController::class, 'calculatePromotionAmount'])
    ->name(config('permission.route.client.bill-calculate-promotion'));

Route::post('/bills', [BillController::class, 'store'])
    ->name(config('permission.route.client.bill-create'));

Route::get('/bills/{bill}', [BillController::class, 'show'])
    ->name(config('permission.route.client.bill-show'));

Route::post('/bills/refund', [BillController::class, 'refund'])
    ->name(config('permission.route.client.bill-refund'));

Route::post('/bills/cancel/{bill}', [BillController::class, 'cancelBill'])
    ->name(config('permission.route.client.bill-cancel'));
