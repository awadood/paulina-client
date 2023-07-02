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
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IDocTypeRepository::class, DocTypeRepository::class);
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
