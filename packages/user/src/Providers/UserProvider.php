<?php

declare(strict_types=1);

namespace Paulina\User\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Paulina\User\Repository\Contracts\IRoleRepository;
use Paulina\User\Repository\Contracts\IUserRepository;
use Paulina\User\Repository\RoleRepository;
use Paulina\User\Repository\UserRepository;

/**
 * Class UserProvider
 * @package Paulina\User\Providers
 * @author Abdul Wadood
 */
class UserProvider extends BaseServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IUserRepository::class, UserRepository::class);
        $this->app->bind(IRoleRepository::class, RoleRepository::class);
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
