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
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IMarketingDateRepository::class => MarketingDateRepository::class,
        IProjectRepository::class => ProjectRepository::class,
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
