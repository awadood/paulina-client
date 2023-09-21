<?php

declare(strict_types=1);

namespace Paulina\Schedule\Providers;

use Illuminate\Support\Facades\Route;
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
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IWorkScheduleRepository::class => WorkScheduleRepository::class,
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
