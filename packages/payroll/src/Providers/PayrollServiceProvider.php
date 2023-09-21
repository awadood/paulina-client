<?php

declare(strict_types=1);

namespace Paulina\Payroll\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Payroll\Repository\Contracts\ISalaryAllowanceRepository;
use Paulina\Payroll\Repository\Contracts\ISalaryBonusRepository;
use Paulina\Payroll\Repository\Contracts\ISalaryDeductionRepository;
use Paulina\Payroll\Repository\Contracts\ISalaryIncrementRepository;
use Paulina\Payroll\Repository\SalaryAllowanceRepository;
use Paulina\Payroll\Repository\SalaryBonusRepository;
use Paulina\Payroll\Repository\SalaryDeductionRepository;
use Paulina\Payroll\Repository\SalaryIncrementRepository;

/**
 * Class PayrollServiceProvider
 * @package Paulina\Payroll\Providers
 * @author Abdul Wadood
 */
class PayrollServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        ISalaryAllowanceRepository::class => SalaryAllowanceRepository::class,
        ISalaryBonusRepository::class => SalaryBonusRepository::class,
        ISalaryDeductionRepository::class => SalaryDeductionRepository::class,
        ISalaryIncrementRepository::class => SalaryIncrementRepository::class,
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
