<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeDate;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IEmployeeDateRepository;

/**
 * Class EmployeeDateRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class EmployeeDateRepository extends BaseRepository implements IEmployeeDateRepository
{
    protected string $model = EmployeeDate::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeDate::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeDate $employeeDate, array $data): void
    {
        $employeeDate->update($data);
    }
}
