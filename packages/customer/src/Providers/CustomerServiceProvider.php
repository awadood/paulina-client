<?php

declare(strict_types=1);

namespace Paulina\Customer\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Customer\Repository\Contracts\ICustomerGroupRepository;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;
use Paulina\Customer\Repository\CustomerGroupRepository;
use Paulina\Customer\Repository\CustomerRepository;

/**
 * Class CustomerServiceProvider
 * @package Paulina\Customer\Providers
 * @author Abdul Wadood
 */
class CustomerServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        ICustomerGroupRepository::class => CustomerGroupRepository::class,
        ICustomerRepository::class => CustomerRepository::class,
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
