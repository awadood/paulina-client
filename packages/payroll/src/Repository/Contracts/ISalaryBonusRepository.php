<?php

declare(strict_types=1);

namespace Paulina\Payroll\Repository\Contracts;

use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ISalaryBonusRepository
 * @package Paulina\Payroll\Repository\Contracts
 * @author Abdul Wadood
 */
interface ISalaryBonusRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $salaryBonusId
     * @param array $data
     */
    public function update(int $salaryBonusId, array $data): void;
}
