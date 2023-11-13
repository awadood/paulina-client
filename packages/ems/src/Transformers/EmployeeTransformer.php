<?php

declare(strict_types=1);

namespace Paulina\Ems\Transformers;

use App\Models\Employee;
use League\Fractal\TransformerAbstract;

/**
 * Class EmployeeTransformer
 * @package Paulina\Ems\Transformers
 * @author Abdul Wadood
 */
class EmployeeTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Employee $employee
     * @return array
     */
    public function transform(Employee $employee): array
    {
        return [
            'id' => $employee->id,
            'resident_id' => $employee->resident_id,
            'legal_name' => $employee->legal_name,
            'calling_name' => $employee->calling_name,
            'name' => $employee->calling_name ?? $employee->legal_name,
            'legal_designation' => $employee->legal_designation,
            'dob' => $employee->dob,
            'nationality' => $employee->nationality,
            'contact_number' => $employee->contact_number,
            'has_dependants' => $employee->has_dependants,
            'employee_number' => $employee->employee_number,
            'joining_date' => $employee->joining_date,
            'termination_date' => $employee->termination_date,
            'termination_reason' => $employee->termination_reason,
            'email' => $employee->email,
            'address' => $employee->address,
            'emergency_contact_person' => $employee->emergency_contact_person,
            'emergency_contact_number' => $employee->emergency_contact_number,
            'additional_info' => $employee->additional_info,
            'photo' => $employee->photo,
            'specialist' => $employee->specialist,
            'gender' => $employee->gender,
            'department_id' => $employee->department_id,
            'education_level_id' => $employee->education_level_id,
            'designation_id' => $employee->designation_id,
            'user_status_code' => $employee->user?->user_status_code,
            'user_status_reason' => $employee->user?->user_status_reason,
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
