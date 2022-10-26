<?php

declare(strict_types=1);

namespace Paulina\Ems\Transformers;

use App\Models\Employee;
use League\Fractal\TransformerAbstract;

/**
 * Class SpecialistTransformer
 * @package Paulina\Ems\Transformers
 * @author Abdul Wadood
 */
class SpecialistTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Employee $employee
     * @return array
     */
    public function transform(Employee $employee): array
    {
        return [
            'id' => $employee->id,
            'name' => $employee->calling_name ?? $employee->legal_name,
            'employee_number' => $employee->employee_number,
            'services' => fractal($employee->services, new class extends TransformerAbstract
            {
                public function transform($service)
                {
                    return [
                        'id' => $service->id,
                        'name' => $service->name,
                    ];
                }
            })
        ];
    }
}
