<?php
declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IEmployeeRepository;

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
        return response()->json($this->repository->list((int) session('client_id')));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function specialists(): JsonResponse
    {
        return response()->json($this->repository->listSpecialists((int) session('client_id')));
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

        $employee = $this->repository->create($data);

        return response()->json($employee, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Employee $employee): JsonResponse
    {
        return response()->json($employee);
    }

    /**
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Employee $employee): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($employee, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Employee $employee): JsonResponse
    {
        $this->repository->destroy($employee->id);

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
            'calling_name' => ['required', 'string', 'max:255'],
            'legal_designation' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'date_format:Y-m-d'],
            'nationality' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:255'],
            'has_dependants' => ['required', 'boolean'],
            'employee_number' => ['string', 'max:255'],
            'joining_date' => ['required', 'date', 'date_format:Y-m-d'],
            'termination_date' => ['string', 'max:255'],
            'termination_reason' => ['string', 'max:255'],
            'email' => ['string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'emergency_contact_person' => ['required', 'string', 'max:255'],
            'emergency_contact_number' => ['required', 'string', 'max:255'],
            'additional_info' => ['string', 'max:255'],
            'photo' => ['string', 'max:255'],
            'specialist' => ['required', 'boolean'],
            'gender' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'integer'],
            'education_level_id' => ['required', 'integer'],
            'designation_id' => ['required', 'integer'],
            'user_id' => ['required', 'integer'],
            'client_branch_id' => ['required', 'integer'],
        ];
        if ($update) {
            $rules['active'] = ['required', 'boolean'];
        }
        return request()->validate($rules);
    }
}
