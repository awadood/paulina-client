<?php
declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\EmployeeEducationLevel;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IEducationLevelRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IEducationLevelRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param \App\Models\EmployeeEducationLevel $educationLevel
     * @param array $data
     */
    public function update(EmployeeEducationLevel $educationLevel, array $data): void;
}
