<?php

declare(strict_types=1);

namespace Paulina\Dcs\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Dcs\Repository\Contracts\IDocTypeRepository;
use Paulina\Dcs\Repository\DocTypeRepository;

/**
 * Class DcsServiceProvider
 * @package Paulina\Dcs\Providers
 * @author Abdul Wadood
 */
class DcsServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IDocTypeRepository::class => DocTypeRepository::class,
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
