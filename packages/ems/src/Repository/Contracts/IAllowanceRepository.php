<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\EmployeeAllowance;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IAllowanceRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IAllowanceRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\EmployeeAllowance $allowance
     * @param array $data
     */
    public function update(EmployeeAllowance $allowance, array $data): void;
}
