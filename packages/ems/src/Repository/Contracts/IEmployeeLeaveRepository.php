<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\EmployeeLeave;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IEmployeeLeaveRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IEmployeeLeaveRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\EmployeeLeave $employeeLeave
     * @param array $data
     */
    public function update(EmployeeLeave $employeeLeave, array $data): void;
}
