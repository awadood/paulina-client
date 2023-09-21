<?php

declare(strict_types=1);

namespace Paulina\Booking\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Booking\Repository\BookingRepository;
use Paulina\Booking\Repository\BillRepository;
use Paulina\Booking\Repository\Contracts\IBookingRepository;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Class BookingServiceProvider
 * @package Paulina\Booking\Providers
 * @author Abdul Wadood
 */
class BookingServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IBookingRepository::class => BookingRepository::class,
        IBillRepository::class => BillRepository::class,
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Route::middleware(['api'])->prefix('api')->group(function () {
            $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
        });
    }
}
