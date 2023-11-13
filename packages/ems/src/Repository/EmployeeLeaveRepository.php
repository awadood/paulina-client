<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeLeave;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IEmployeeLeaveRepository;

/**
 * Class EmployeeLeaveRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class EmployeeLeaveRepository extends BaseRepository implements IEmployeeLeaveRepository
{
    protected string $model = EmployeeEmployeeLeave::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeEmployeeLeave::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeLeave $employeeLeave, array $data): void
    {
        $employeeLeave->update($data);
    }
}
