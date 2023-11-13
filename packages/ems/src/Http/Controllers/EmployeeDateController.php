<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeDate;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IEmployeeDateRepository;

/**
 * Class EmployeeDateController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class EmployeeDateController extends Controller
{
    private IEmployeeDateRepository $repository;

    public function __construct(IEmployeeDateRepository $repository)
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
        return response()->json($this->repository->list((int)session('client_id')));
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

        $employeeDate = $this->repository->create($data);

        return response()->json($employeeDate, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeDate $employeeDate
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(EmployeeDate $employeeDate): JsonResponse
    {
        return response()->json($employeeDate);
    }

    /**
     * @param \App\Models\EmployeeDate $employeeDate
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(EmployeeDate $employeeDate): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($employeeDate, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeDate $employeeDate
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(EmployeeDate $employeeDate): JsonResponse
    {
        $this->repository->destroy($employeeDate->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'notify_before_days' => ['required', 'integer'],
            'date_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
