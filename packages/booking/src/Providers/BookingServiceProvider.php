<?php

declare(strict_types=1);

namespace Paulina\Booking\Providers;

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
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IBookingRepository::class, BookingRepository::class);
        $this->app->bind(IBillRepository::class, BillRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');
    }
}
