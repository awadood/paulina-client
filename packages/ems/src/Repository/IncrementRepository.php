<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeIncrement;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IIncrementRepository;

/**
 * Class IncrementRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class IncrementRepository extends BaseRepository implements IIncrementRepository
{
    protected string $model = EmployeeIncrement::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeIncrement::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeIncrement $increment, array $data): void
    {
        $increment->update($data);
    }
}
