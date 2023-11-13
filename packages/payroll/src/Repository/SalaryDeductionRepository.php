<?php

declare(strict_types=1);

namespace Paulina\Payroll\Repository;

use App\Models\SalaryDeduction;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Payroll\Repository\Contracts\ISalaryDeductionRepository;

/**
 * Class SalaryDeductionRepository
 * @package Paulina\Payroll\Repository
 * @author Abdul Wadood
 */
class SalaryDeductionRepository extends BaseRepository implements ISalaryDeductionRepository
{
    protected string $model = SalaryDeduction::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return SalaryDeduction::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $salaryDeductionId, array $data): void
    {
        $salaryDeduction = SalaryDeduction::findOrFail($salaryDeductionId);
        $salaryDeduction->update($data);
    }
}
