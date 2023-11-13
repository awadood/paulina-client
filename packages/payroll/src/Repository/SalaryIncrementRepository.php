<?php

declare(strict_types=1);

namespace Paulina\Payroll\Repository;

use App\Models\SalaryIncrement;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Payroll\Repository\Contracts\ISalaryIncrementRepository;

/**
 * Class SalaryIncrementRepository
 * @package Paulina\Payroll\Repository
 * @author Abdul Wadood
 */
class SalaryIncrementRepository extends BaseRepository implements ISalaryIncrementRepository
{
    protected string $model = SalaryIncrement::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return SalaryIncrement::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $salaryIncrementId, array $data): void
    {
        $salaryIncrement = SalaryIncrement::findOrFail($salaryIncrementId);
        $salaryIncrement->update($data);
    }
}
