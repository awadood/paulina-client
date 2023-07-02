<?php

declare(strict_types=1);

namespace Paulina\Product\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Product\Repository\Contracts\IProductGroupRepository;
use Paulina\Product\Repository\Contracts\IProductRepository;
use Paulina\Product\Repository\Contracts\IStockItemRepository;
use Paulina\Product\Repository\Contracts\IStockRepository;
use Paulina\Product\Repository\ProductGroupRepository;
use Paulina\Product\Repository\ProductRepository;
use Paulina\Product\Repository\StockItemRepository;
use Paulina\Product\Repository\StockRepository;

/**
 * Class ProductServiceProvider
 * @package Paulina\Product\Providers
 * @author Abdul Wadood
 */
class ProductServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IProductGroupRepository::class, ProductGroupRepository::class);
        $this->app->bind(IProductRepository::class, ProductRepository::class);
        $this->app->bind(IStockItemRepository::class, StockItemRepository::class);
        $this->app->bind(IStockRepository::class, StockRepository::class);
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
