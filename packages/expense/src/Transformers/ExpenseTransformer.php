<?php

declare(strict_types=1);

namespace Paulina\Expense\Transformers;

use App\Models\Expense;
use League\Fractal\TransformerAbstract;

/**
 * Class ExpenseTransformer
 * @package Paulina\Expense\Transformers
 * @author Abdul Wadood
 */
class ExpenseTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Expense $service
     * @return array
     */
    public function transform(Expense $service): array
    {
        return [
            'id' => $service->id,
            'name' => $service->name,
            'description' => $service->description,
            'active' => $service->active,
        ];
    }
}
