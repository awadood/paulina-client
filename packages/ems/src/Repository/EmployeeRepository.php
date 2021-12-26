<?php
declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\Employee;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IEmployeeRepository;

/**
 * Class EmployeeRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class EmployeeRepository extends BaseRepository implements IEmployeeRepository
{
    protected string $model = Employee::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Employee::with('user')
            ->where('client_id', $clientId)
            ->where('active', true)
            ->orderBy('calling_name')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function listSpecialists(int $clientId): Collection|static
    {
        return Employee::with('user')
            ->where('client_id', $clientId)
            ->where('active', true)
            ->where('specialist', true)
            ->orderBy('calling_name')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function listSpecialistsForAgenda(int $clientId): Collection|static
    {
        return Employee::with('services')
            ->with('attendance')
            ->where('specialist', '=', true)
            ->where('active', '=', true)
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Employee $employee, array $data): void
    {
        $employee->update($data);
    }
}
