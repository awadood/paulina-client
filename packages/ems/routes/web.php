<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Paulina\Ems\Http\Controllers\AllowanceController;
use Paulina\Ems\Http\Controllers\BonusController;
use Paulina\Ems\Http\Controllers\DeductionController;
use Paulina\Ems\Http\Controllers\DepartmentController;
use Paulina\Ems\Http\Controllers\DependantController;
use Paulina\Ems\Http\Controllers\DesignationController;
use Paulina\Ems\Http\Controllers\EducationLevelController;
use Paulina\Ems\Http\Controllers\EmployeeController;
use Paulina\Ems\Http\Controllers\EmployeeDateController;
use Paulina\Ems\Http\Controllers\EmployeeLeaveController;
use Paulina\Ems\Http\Controllers\GratuityDemandController;
use Paulina\Ems\Http\Controllers\IncrementController;
use Paulina\Ems\Http\Controllers\LeaveController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index'])
        ->name(config('permission.route.client.department-index'));
    Route::post('/departments', [DepartmentController::class, 'store'])
        ->name(config('permission.route.client.department-store'));
    Route::get('/departments/{department}', [DepartmentController::class, 'show'])
        ->name(config('permission.route.client.department-show'));
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])
        ->name(config('permission.route.client.department-update'));
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])
        ->name(config('permission.route.client.department-destroy'));

    Route::get('/designations', [DesignationController::class, 'index'])
        ->name(config('permission.route.client.designation-index'));
    Route::post('/designations', [DesignationController::class, 'store'])
        ->name(config('permission.route.client.designation-store'));
    Route::get('/designations/{designation}', [DesignationController::class, 'show'])
        ->name(config('permission.route.client.designation-show'));
    Route::put('/designations/{designation}', [DesignationController::class, 'update'])
        ->name(config('permission.route.client.designation-update'));
    Route::delete('/designations/{designation}', [DesignationController::class, 'destroy'])
        ->name(config('permission.route.client.designation-destroy'));

    Route::get('/education/levels', [EducationLevelController::class, 'index'])
        ->name(config('permission.route.client.education-level-index'));
    Route::post('/education/levels', [EducationLevelController::class, 'store'])
        ->name(config('permission.route.client.education-level-store'));
    Route::get('/education/levels/{educationLevel}', [EducationLevelController::class, 'show'])
        ->name(config('permission.route.client.education-level-show'));
    Route::put('/education/levels/{educationLevel}', [EducationLevelController::class, 'update'])
        ->name(config('permission.route.client.education-level-update'));
    Route::delete('/education/levels/{educationLevel}', [EducationLevelController::class, 'destroy'])
        ->name(config('permission.route.client.education-level-destroy'));

    Route::get('/leaves', [LeaveController::class, 'index'])
        ->name(config('permission.route.client.leave-index'));
    Route::post('/leaves', [LeaveController::class, 'store'])
        ->name(config('permission.route.client.leave-store'));
    Route::get('/leaves/{leave}', [LeaveController::class, 'show'])
        ->name(config('permission.route.client.leave-show'));
    Route::put('/leaves/{leave}', [LeaveController::class, 'update'])
        ->name(config('permission.route.client.leave-update'));
    Route::delete('/leaves/{leave}', [LeaveController::class, 'destroy'])
        ->name(config('permission.route.client.leave-destroy'));

    Route::get('/employees/allowances', [AllowanceController::class, 'index'])
        ->name(config('permission.route.client.allowance-index'));
    Route::post('/employees/allowances', [AllowanceController::class, 'store'])
        ->name(config('permission.route.client.allowance-store'));
    Route::get('/employees/allowances/{allowance}', [AllowanceController::class, 'show'])
        ->name(config('permission.route.client.allowance-show'));
    Route::put('/employees/allowances/{allowance}', [AllowanceController::class, 'update'])
        ->name(config('permission.route.client.allowance-update'));
    Route::delete('/employees/allowances/{allowance}', [AllowanceController::class, 'destroy'])
        ->name(config('permission.route.client.allowance-destroy'));

    Route::get('/employees/bonuses', [BonusController::class, 'index'])
        ->name(config('permission.route.client.bonus-index'));
    Route::post('/employees/bonuses', [BonusController::class, 'store'])
        ->name(config('permission.route.client.bonus-store'));
    Route::get('/employees/bonuses/{bonus}', [BonusController::class, 'show'])
        ->name(config('permission.route.client.bonus-show'));
    Route::put('/employees/bonuses/{bonus}', [BonusController::class, 'update'])
        ->name(config('permission.route.client.bonus-update'));
    Route::delete('/employees/bonuses/{bonus}', [BonusController::class, 'destroy'])
        ->name(config('permission.route.client.bonus-destroy'));

    Route::get('/employees/deductions', [DeductionController::class, 'index'])
        ->name(config('permission.route.client.deduction-index'));
    Route::post('/employees/deductions', [DeductionController::class, 'store'])
        ->name(config('permission.route.client.deduction-store'));
    Route::get('/employees/deductions/{deduction}', [DeductionController::class, 'show'])
        ->name(config('permission.route.client.deduction-show'));
    Route::put('/employees/deductions/{deduction}', [DeductionController::class, 'update'])
        ->name(config('permission.route.client.deduction-update'));
    Route::delete('/employees/deductions/{deduction}', [DeductionController::class, 'destroy'])
        ->name(config('permission.route.client.deduction-destroy'));

    Route::get('/employees/dependants', [DependantController::class, 'index'])
        ->name(config('permission.route.client.dependant-index'));
    Route::post('/employees/dependants', [DependantController::class, 'store'])
        ->name(config('permission.route.client.dependant-store'));
    Route::get('/employees/dependants/{dependant}', [DependantController::class, 'show'])
        ->name(config('permission.route.client.dependant-show'));
    Route::put('/employees/dependants/{dependant}', [DependantController::class, 'update'])
        ->name(config('permission.route.client.dependant-update'));
    Route::delete('/employees/dependants/{dependant}', [DependantController::class, 'destroy'])
        ->name(config('permission.route.client.dependant-destroy'));

    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name(config('permission.route.client.employee-index'));
    Route::get('/specialists', [EmployeeController::class, 'specialists'])
        ->name(config('permission.route.client.specialist-index'));
    Route::post('/employees', [EmployeeController::class, 'store'])
        ->name(config('permission.route.client.employee-store'));
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])
        ->name(config('permission.route.client.employee-show'));
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
        ->name(config('permission.route.client.employee-update'));
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])
        ->name(config('permission.route.client.employee-destroy'));

    Route::get('/employees/dates', [EmployeeDateController::class, 'index'])
        ->name(config('permission.route.client.employee-date-index'));
    Route::post('/employees/dates', [EmployeeDateController::class, 'store'])
        ->name(config('permission.route.client.employee-date-store'));
    Route::get('/employees/dates/{employeeDate}', [EmployeeDateController::class, 'show'])
        ->name(config('permission.route.client.employee-date-show'));
    Route::put('/employees/dates/{employeeDate}', [EmployeeDateController::class, 'update'])
        ->name(config('permission.route.client.employee-date-update'));
    Route::delete('/employees/dates/{employeeDate}', [EmployeeDateController::class, 'destroy'])
        ->name(config('permission.route.client.employee-date-destroy'));

    Route::get('/employees/leaves', [EmployeeLeaveController::class, 'index'])
        ->name(config('permission.route.client.employee-leave-index'));
    Route::post('/employees/leaves', [EmployeeLeaveController::class, 'store'])
        ->name(config('permission.route.client.employee-leave-store'));
    Route::get('/employees/leaves/{employeeLeave}', [EmployeeLeaveController::class, 'show'])
        ->name(config('permission.route.client.employee-leave-show'));
    Route::put('/employees/leaves/{employeeLeave}', [EmployeeLeaveController::class, 'update'])
        ->name(config('permission.route.client.employee-leave-update'));
    Route::delete('/employees/leaves/{employeeLeave}', [EmployeeLeaveController::class, 'destroy'])
        ->name(config('permission.route.client.employee-leave-destroy'));

    Route::get('/employees/gratuity/demands', [GratuityDemandController::class, 'index'])
        ->name(config('permission.route.client.gratuity-demand-index'));
    Route::post('/employees/gratuity/demands', [GratuityDemandController::class, 'store'])
        ->name(config('permission.route.client.gratuity-demand-store'));
    Route::get('/employees/gratuity/demands/{gratuityDemand}', [GratuityDemandController::class, 'show'])
        ->name(config('permission.route.client.gratuity-demand-show'));
    Route::put('/employees/gratuity/demands/{gratuityDemand}', [GratuityDemandController::class, 'update'])
        ->name(config('permission.route.client.gratuity-demand-update'));
    Route::delete('/employees/gratuity/demands/{gratuityDemand}', [GratuityDemandController::class, 'destroy'])
        ->name(config('permission.route.client.gratuity-demand-destroy'));

    Route::get('/employees/increments', [IncrementController::class, 'index'])
        ->name(config('permission.route.client.employee-increment-index'));
    Route::post('/employees/increments', [IncrementController::class, 'store'])
        ->name(config('permission.route.client.employee-increment-store'));
    Route::get('/employees/increments/{increment}', [IncrementController::class, 'show'])
        ->name(config('permission.route.client.employee-increment-show'));
    Route::put('/employees/increments/{increment}', [IncrementController::class, 'update'])
        ->name(config('permission.route.client.employee-increment-update'));
    Route::delete('/employees/increments/{increment}', [IncrementController::class, 'destroy'])
        ->name(config('permission.route.client.employee-increment-destroy'));
});
