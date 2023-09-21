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
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IProductGroupRepository::class => ProductGroupRepository::class,
        IProductRepository::class => ProductRepository::class,
        IStockItemRepository::class => StockItemRepository::class,
        IStockRepository::class => StockRepository::class,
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
