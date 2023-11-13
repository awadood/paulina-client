<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeDependant;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IDependantRepository;

/**
 * Class DependantRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class DependantRepository extends BaseRepository implements IDependantRepository
{
    protected string $model = EmployeeDependant::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeDependant::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeDependant $dependant, array $data): void
    {
        $dependant->update($data);
    }
}
