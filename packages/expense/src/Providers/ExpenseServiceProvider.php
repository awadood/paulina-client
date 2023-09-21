<?php

declare(strict_types=1);

namespace Paulina\Expense\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Expense\Repository\Contracts\IExpenseRepository;
use Paulina\Expense\Repository\ExpenseRepository;

/**
 * Class ExpenseServiceProvider
 * @package Paulina\Expense\Providers
 * @author Abdul Wadood
 */
class ExpenseServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IExpenseRepository::class => ExpenseRepository::class,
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
