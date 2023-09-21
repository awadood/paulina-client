<?php

declare(strict_types=1);

namespace Paulina\Dates\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Dates\Repository\Contracts\IDateTypeRepository;
use Paulina\Dates\Repository\DateTypeRepository;

/**
 * Class DatesServiceProvider
 * @package Paulina\Dates\Providers
 * @author Abdul Wadood
 */
class DatesServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IDateTypeRepository::class => DateTypeRepository::class,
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
