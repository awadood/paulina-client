<?php

declare(strict_types=1);

namespace Paulina\Expense\Repository;

use App\Models\Expense;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Expense\Repository\Contracts\IExpenseRepository;

/**
 * Class ExpenseRepository
 * @package Paulina\Expense\Repository
 * @author Abdul Wadood
 */
class ExpenseRepository extends BaseRepository implements IExpenseRepository
{
    protected string $model = Expense::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Expense::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Expense $expense, array $data): void
    {
        $expense->update($data);
    }
}
