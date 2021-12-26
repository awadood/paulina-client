<?php
declare(strict_types=1);

namespace Paulina\Ems\Transformers;

use App\Models\EmployeeDesignation;
use League\Fractal\TransformerAbstract;

/**
 * Class DesignationTransformer
 * @package Paulina\Ems\Transformers
 * @author Abdul Wadood
 */
class DesignationTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\EmployeeDesignation $designation
     * @return array
     */
    public function transform(EmployeeDesignation $designation): array
    {
        return [
            'id' => $designation->id,
            'title' => $designation->title,
        ];
    }
}
