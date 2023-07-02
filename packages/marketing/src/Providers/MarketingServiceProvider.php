<?php

declare(strict_types=1);

namespace Paulina\Marketing\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Marketing\Repository\Contracts\IMarketingDateRepository;
use Paulina\Marketing\Repository\Contracts\IProjectRepository;
use Paulina\Marketing\Repository\MarketingDateRepository;
use Paulina\Marketing\Repository\ProjectRepository;

/**
 * Class MarketingServiceProvider
 * @package Paulina\Marketing\Providers
 * @author Abdul Wadood
 */
class MarketingServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IMarketingDateRepository::class, MarketingDateRepository::class);
        $this->app->bind(IProjectRepository::class, ProjectRepository::class);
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
