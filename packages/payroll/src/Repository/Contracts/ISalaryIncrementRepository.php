<?php

declare(strict_types=1);

namespace Paulina\Payroll\Repository\Contracts;

use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ISalaryIncrementRepository
 * @package Paulina\Payroll\Repository\Contracts
 * @author Abdul Wadood
 */
interface ISalaryIncrementRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $salaryIncrementId
     * @param array $data
     */
    public function update(int $salaryIncrementId, array $data): void;
}
