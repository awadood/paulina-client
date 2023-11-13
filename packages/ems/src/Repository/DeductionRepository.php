<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeDeduction;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IDeductionRepository;

/**
 * Class DeductionRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class DeductionRepository extends BaseRepository implements IDeductionRepository
{
    protected string $model = EmployeeDeduction::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeDeduction::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeDeduction $deduction, array $data): void
    {
        $deduction->update($data);
    }
}
