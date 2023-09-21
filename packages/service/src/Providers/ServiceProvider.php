<?php

declare(strict_types=1);

namespace Paulina\Service\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Paulina\Service\Repository\Contracts\IServiceGroupRepository;
use Paulina\Service\Repository\Contracts\IServiceRepository;
use Paulina\Service\Repository\ServiceGroupRepository;
use Paulina\Service\Repository\ServiceRepository;

/**
 * Class ServiceProvider
 * @package Paulina\Service\Providers
 * @author Abdul Wadood
 */
class ServiceProvider extends BaseServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IServiceGroupRepository::class => ServiceGroupRepository::class,
        IServiceRepository::class => ServiceRepository::class,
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
