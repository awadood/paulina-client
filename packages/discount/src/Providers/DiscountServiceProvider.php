<?php

declare(strict_types=1);

namespace Paulina\Discount\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Discount\Repository\Contracts\IDiscountRepository;
use Paulina\Discount\Repository\DiscountRepository;

/**
 * Class DiscountServiceProvider
 * @package Paulina\Discount\Providers
 * @author Abdul Wadood
 */
class DiscountServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IDiscountRepository::class => DiscountRepository::class,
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
