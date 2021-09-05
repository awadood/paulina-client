<?php
declare(strict_types=1);

namespace Paulina\Appointment\Providers;

use Illuminate\Support\ServiceProvider;
use Paulina\Appointment\Repository\AppointmentRepository;
use Paulina\Appointment\Repository\BillRepository;
use Paulina\Appointment\Repository\Contracts\IAppointmentRepository;
use Paulina\Appointment\Repository\Contracts\IBillRepository;

/**
 * Class AppointmentServiceProvider
 * @package Paulina\Appointment\Providers
 * @author Abdul Wadood
 */
class AppointmentServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IAppointmentRepository::class, AppointmentRepository::class);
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
