<?php
declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\Employee;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IEmployeeRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface IEmployeeRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listSpecialists(int $clientId): Collection|static;

    /**
     * It provides the list of all specialist along with the services (s)he can
     * do and the attendance status. So the agenda can have a feature of
     * displaying employee attendance status whether or not the specialist is on duty.
     *
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listSpecialistsForAgenda(int $clientId): Collection|static;

    /**
     * @param \App\Models\Employee $employee
     * @param array $data
     */
    public function update(Employee $employee, array $data): void;
}
