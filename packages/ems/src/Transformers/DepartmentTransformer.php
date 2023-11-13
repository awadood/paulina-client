<?php

declare(strict_types=1);

namespace Paulina\Ems\Transformers;

use App\Models\Department;
use League\Fractal\TransformerAbstract;

/**
 * Class DepartmentTransformer
 * @package Paulina\Ems\Transformers
 * @author Abdul Wadood
 */
class DepartmentTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Department $department
     * @return array
     */
    public function transform(Department $department): array
    {
        return [
            'id' => $department->id,
            'title' => $department->title,
        ];
    }
}
