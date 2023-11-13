<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\Department;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IDepartmentRepository;

/**
 * Class DepartmentRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class DepartmentRepository extends BaseRepository implements IDepartmentRepository
{
    protected string $model = Department::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Department::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Department $department, array $data): void
    {
        $department->update($data);
    }
}
