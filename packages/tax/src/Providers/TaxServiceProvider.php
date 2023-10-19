<?php

declare(strict_types=1);

namespace Paulina\Tax\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Tax\Repository\Contracts\ITaxRepository;
use Paulina\Tax\Repository\TaxRepository;

/**
 * Class TaxServiceProvider
 * @package Paulina\Tax\Providers
 * @author Abdul Wadood
 */
class TaxServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        ITaxRepository::class => TaxRepository::class,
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
