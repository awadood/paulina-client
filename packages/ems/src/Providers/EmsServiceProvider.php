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
     * All of the container bindings that should be registered.
     *
     */
    public array $bindings = [
        IAllowanceRepository::class => AllowanceRepository::class,
        IBonusRepository::class => BonusRepository::class,
        IDeductionRepository::class => DeductionRepository::class,
        IDepartmentRepository::class => DepartmentRepository::class,
        IDependantRepository::class => DependantRepository::class,
        IDesignationRepository::class => DesignationRepository::class,
        IEducationLevelRepository::class => EducationLevelRepository::class,
        IEmployeeDateRepository::class => EmployeeDateRepository::class,
        IEmployeeLeaveRepository::class => EmployeeLeaveRepository::class,
        IEmployeeRepository::class => EmployeeRepository::class,
        IGratuityDemandRepository::class => GratuityDemandRepository::class,
        IIncrementRepository::class => IncrementRepository::class,
        ILeaveRepository::class => LeaveRepository::class,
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
