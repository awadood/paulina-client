<?php
declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeDesignation;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IDesignationRepository;

/**
 * Class DesignationRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class DesignationRepository extends BaseRepository implements IDesignationRepository
{
    protected string $model = EmployeeDesignation::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeDesignation::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeDesignation $designation, array $data): void
    {
        $designation->update($data);
    }
}
