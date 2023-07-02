<?php

declare(strict_types=1);

namespace Paulina\Promotion\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Promotion\Repository\Contracts\ICouponRepository;
use Paulina\Promotion\Repository\Contracts\IPromotionRepository;
use Paulina\Promotion\Repository\CouponRepository;
use Paulina\Promotion\Repository\PromotionRepository;

/**
 * Class PromotionServiceProvider
 * @package Paulina\Promotion\Providers
 * @author Abdul Wadood
 */
class PromotionServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/promotion.php', 'promotion');

        $this->app->bind(ICouponRepository::class, CouponRepository::class);
        $this->app->bind(IPromotionRepository::class, PromotionRepository::class);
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

        $this->publishes([
            __DIR__ . '/../../config/promotion.php' => config_path('promotion.php'),
        ]);
    }
}
