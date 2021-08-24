<?php
declare(strict_types=1);

namespace Paulina\Accounts\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Class AccountsServiceProvider
 * @package Paulina\Accounts\Providers
 * @author Abdul Wadood
 */
class AccountsServiceProvider extends ServiceProvider
{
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
        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');
    }
}
