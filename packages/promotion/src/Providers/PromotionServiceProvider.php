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
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        ICouponRepository::class => CouponRepository::class,
        IPromotionRepository::class => PromotionRepository::class,
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/promotion.php', 'promotion');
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

        $this->publishes([
            __DIR__ . '/../../config/promotion.php' => config_path('promotion.php'),
        ]);
    }
}
