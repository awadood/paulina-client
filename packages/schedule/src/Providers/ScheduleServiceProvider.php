<?php
declare(strict_types=1);

namespace Paulina\Schedule\Providers;

use Illuminate\Support\ServiceProvider;
use Paulina\Schedule\Repository\Contracts\IWorkScheduleRepository;
use Paulina\Schedule\Repository\WorkScheduleRepository;

/**
 * Class ScheduleServiceProvider
 * @package Paulina\Schedule\Providers
 * @author Abdul Wadood
 */
class ScheduleServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IWorkScheduleRepository::class, WorkScheduleRepository::class);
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
