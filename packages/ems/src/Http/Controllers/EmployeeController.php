<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\IntegerArrayRule;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IEmployeeRepository;
use Paulina\Ems\Transformers\EmployeeTransformer;
use Paulina\Ems\Transformers\SpecialistTransformer;

/**
 * Class EmployeeController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class EmployeeController extends Controller
{
    private IEmployeeRepository $repository;

    public function __construct(IEmployeeRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $employees = $this->repository->list((int) session('client_id'));
        return response()->json(fractal()->collection($employees)->transformWith(new EmployeeTransformer())->toArray());
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function specialists(): JsonResponse
    {
        $employees = $this->repository->listSpecialists((int) session('client_id'));
        return response()->json(fractal()->collection($employees)->transformWith(new SpecialistTransformer())->toArray());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(): JsonResponse
    {
        $data = $this->validatedData();
        $data['client_id'] = session('client_id');
        $data['registered_by'] = session('user_id');
        $data['modified_by'] = session('user_id');

        $employee = $this->repository->create($data);

        return response()->json(fractal()->item($employee)->transformWith(new EmployeeTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Employee $employee): JsonResponse
    {
        return response()->json(fractal()->item($employee)->transformWith(new EmployeeTransformer())->toArray());
    }

    /**
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Employee $employee): JsonResponse
    {
        $data = $this->validatedData(true);
        $data['modified_by'] = session('user_id');

        $this->repository->update($employee, $data);

        return response()->json(fractal()->item($employee)->transformWith(new EmployeeTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Employee $employee): JsonResponse
    {
        $this->repository->disableIfNotDestroy($employee);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = [
            'resident_id' => ['required', 'string', 'max:255'],
            'legal_name' => ['required', 'string', 'max:255'],
            'calling_name' => ['nullable', 'string', 'max:255'],
            'legal_designation' => ['nullable', 'string', 'max:255'],
            'dob' => ['nullable', 'date', 'date_format:Y-m-d'],
            'nationality' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:255'],
            'has_dependants' => ['required', 'boolean'],
            'employee_number' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date', 'date_format:Y-m-d'],
            'termination_date' => ['nullable', 'string', 'max:255'],
            'termination_reason' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'emergency_contact_person' => ['nullable', 'string', 'max:255'],
            'emergency_contact_number' => ['nullable', 'string', 'max:255'],
            'additional_info' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:255'],
            'specialist' => ['required', 'boolean'],
            'gender' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'integer'],
            'education_level_id' => ['required', 'integer'],
            'designation_id' => ['required', 'integer'],
            'services' => ['required_if:specialist,true', new IntegerArrayRule],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
        }
        return request()->validate($rules);
    }
}
