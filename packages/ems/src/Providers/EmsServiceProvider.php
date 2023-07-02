<?php

declare(strict_types=1);

namespace Paulina\Ems\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Paulina\Ems\Repository\AllowanceRepository;
use Paulina\Ems\Repository\BonusRepository;
use Paulina\Ems\Repository\Contracts\IAllowanceRepository;
use Paulina\Ems\Repository\Contracts\IBonusRepository;
use Paulina\Ems\Repository\Contracts\IDeductionRepository;
use Paulina\Ems\Repository\Contracts\IDepartmentRepository;
use Paulina\Ems\Repository\Contracts\IDependantRepository;
use Paulina\Ems\Repository\Contracts\IDesignationRepository;
use Paulina\Ems\Repository\Contracts\IEducationLevelRepository;
use Paulina\Ems\Repository\Contracts\IEmployeeDateRepository;
use Paulina\Ems\Repository\Contracts\IEmployeeLeaveRepository;
use Paulina\Ems\Repository\Contracts\IEmployeeRepository;
use Paulina\Ems\Repository\Contracts\IGratuityDemandRepository;
use Paulina\Ems\Repository\Contracts\IIncrementRepository;
use Paulina\Ems\Repository\Contracts\ILeaveRepository;
use Paulina\Ems\Repository\DeductionRepository;
use Paulina\Ems\Repository\DepartmentRepository;
use Paulina\Ems\Repository\DependantRepository;
use Paulina\Ems\Repository\DesignationRepository;
use Paulina\Ems\Repository\EducationLevelRepository;
use Paulina\Ems\Repository\EmployeeDateRepository;
use Paulina\Ems\Repository\EmployeeLeaveRepository;
use Paulina\Ems\Repository\EmployeeRepository;
use Paulina\Ems\Repository\GratuityDemandRepository;
use Paulina\Ems\Repository\IncrementRepository;
use Paulina\Ems\Repository\LeaveRepository;

/**
 * Class EmsServiceProvider
 * @package Paulina\Ems\Providers
 * @author Abdul Wadood
 */
class EmsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(IAllowanceRepository::class, AllowanceRepository::class);
        $this->app->bind(IBonusRepository::class, BonusRepository::class);
        $this->app->bind(IDeductionRepository::class, DeductionRepository::class);
        $this->app->bind(IDepartmentRepository::class, DepartmentRepository::class);
        $this->app->bind(IDependantRepository::class, DependantRepository::class);
        $this->app->bind(IDesignationRepository::class, DesignationRepository::class);
        $this->app->bind(IEducationLevelRepository::class, EducationLevelRepository::class);
        $this->app->bind(IEmployeeDateRepository::class, EmployeeDateRepository::class);
        $this->app->bind(IEmployeeLeaveRepository::class, EmployeeLeaveRepository::class);
        $this->app->bind(IEmployeeRepository::class, EmployeeRepository::class);
        $this->app->bind(IGratuityDemandRepository::class, GratuityDemandRepository::class);
        $this->app->bind(IIncrementRepository::class, IncrementRepository::class);
        $this->app->bind(ILeaveRepository::class, LeaveRepository::class);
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
