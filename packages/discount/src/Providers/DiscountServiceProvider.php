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
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IDiscountRepository::class, DiscountRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Route::middleware(['auth:sanctum'])->prefix('api')->group(function () {
            $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
        });
    }
}
