<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeLeave;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IEmployeeLeaveRepository;

/**
 * Class EmployeeLeaveController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class EmployeeLeaveController extends Controller
{
    private IEmployeeLeaveRepository $repository;

    public function __construct(IEmployeeLeaveRepository $repository)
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

        $employeeLeave = $this->repository->create($data);

        return response()->json($employeeLeave, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeLeave $employeeLeave
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeLeave $employeeLeave): JsonResponse
    {
        parent::isIllegalAttempt([$employeeLeave->employee]);

        return response()->json($employeeLeave);
    }

    /**
     * @param \App\Models\EmployeeLeave $employeeLeave
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeLeave $employeeLeave): JsonResponse
    {
        parent::isIllegalAttempt([$employeeLeave->employee]);

        $data = $this->validatedData();
        $this->repository->update($employeeLeave, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeLeave $employeeLeave
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeLeave $employeeLeave): JsonResponse
    {
        parent::isIllegalAttempt([$employeeLeave->employee]);

        $this->repository->destroy($employeeLeave->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'leave_date' => ['required', 'date', 'date_format:Y-m-d'],
            'leave_count' => ['required', 'numeric'],
            'reason' => ['string', 'max:255'],
            'dismissed' => ['required', 'boolean'],
            'approved' => ['required', 'boolean'],
            'approved_at' => ['date', 'date_format:Y-m-d H:i:s'],
            'notes' => ['string', 'max:255'],
            'adjustment_leave' => ['required', 'boolean'],
            'leave_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
