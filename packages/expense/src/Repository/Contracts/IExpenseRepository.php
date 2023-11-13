<?php

declare(strict_types=1);

namespace Paulina\Expense\Repository\Contracts;

use App\Models\Expense;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IExpenseRepository
 * @package Paulina\Expense\Repository\Contracts
 * @author Abdul Wadood
 */
interface IExpenseRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\Expense $expense
     * @param array $data
     */
    public function update(Expense $expense, array $data): void;
}
