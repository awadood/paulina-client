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
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IUserRepository::class => UserRepository::class,
        IRoleRepository::class => RoleRepository::class,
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
