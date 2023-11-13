<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\EmployeeIncrement;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IIncrementRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IIncrementRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\EmployeeIncrement $increment
     * @param array $data
     */
    public function update(EmployeeIncrement $increment, array $data): void;
}
