<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\Department;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IDepartmentRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IDepartmentRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param \App\Models\Department $department
     * @param array $data
     */
    public function update(Department $department, array $data): void;
}
