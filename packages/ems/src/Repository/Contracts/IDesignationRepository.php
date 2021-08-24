<?php
declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\EmployeeDesignation;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IDesignationRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IDesignationRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param EmployeeDesignation $designation
     * @param array $data
     */
    public function update(EmployeeDesignation $designation, array $data): void;
}
