<?php

declare(strict_types=1);

namespace Paulina\Payroll\Repository;

use App\Models\SalaryAllowance;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Payroll\Repository\Contracts\ISalaryAllowanceRepository;

/**
 * Class SalaryAllowanceRepository
 * @package Paulina\Payroll\Repository
 * @author Abdul Wadood
 */
class SalaryAllowanceRepository extends BaseRepository implements ISalaryAllowanceRepository
{
    protected string $model = SalaryAllowance::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return SalaryAllowance::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $salaryAllowanceId, array $data): void
    {
        $salaryAllowance = SalaryAllowance::findOrFail($salaryAllowanceId);
        $salaryAllowance->update($data);
    }
}
