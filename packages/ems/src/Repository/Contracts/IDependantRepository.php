<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\EmployeeDependant;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IDependantRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IDependantRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\EmployeeDependant $dependant
     * @param array $data
     */
    public function update(EmployeeDependant $dependant, array $data): void;
}
