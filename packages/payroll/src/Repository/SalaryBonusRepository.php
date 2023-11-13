<?php

declare(strict_types=1);

namespace Paulina\Payroll\Repository;

use App\Models\SalaryBonus;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Payroll\Repository\Contracts\ISalaryBonusRepository;

/**
 * Class SalaryBonusRepository
 * @package Paulina\Payroll\Repository
 * @author Abdul Wadood
 */
class SalaryBonusRepository extends BaseRepository implements ISalaryBonusRepository
{
    protected string $model = SalaryBonus::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return SalaryBonus::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $salaryBonusId, array $data): void
    {
        $salaryBonus = SalaryBonus::findOrFail($salaryBonusId);
        $salaryBonus->update($data);
    }
}
