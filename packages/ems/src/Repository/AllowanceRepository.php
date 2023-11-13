<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeAllowance;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IAllowanceRepository;

/**
 * Class AllowanceRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class AllowanceRepository extends BaseRepository implements IAllowanceRepository
{
    protected string $model = EmployeeAllowance::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeAllowance::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeAllowance $allowance, array $data): void
    {
        $allowance->update($data);
    }
}
