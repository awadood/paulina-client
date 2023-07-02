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
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IExpenseRepository::class, ExpenseRepository::class);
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
