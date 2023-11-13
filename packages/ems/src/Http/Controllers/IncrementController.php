<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeIncrement;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IIncrementRepository;

/**
 * Class IncrementController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class IncrementController extends Controller
{
    private IIncrementRepository $repository;

    public function __construct(IIncrementRepository $repository)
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
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(): JsonResponse
    {
        $data = $this->validatedData();
        $data['client_id'] = session('client_id');

        $increment = $this->repository->create($data);

        return response()->json($increment, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeIncrement $increment
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeIncrement $increment): JsonResponse
    {
        parent::isIllegalAttempt([$increment->employee]);

        return response()->json($increment);
    }

    /**
     * @param \App\Models\EmployeeIncrement $increment
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeIncrement $increment): JsonResponse
    {
        parent::isIllegalAttempt([$increment->employee]);

        $data = $this->validatedData();
        $this->repository->update($increment, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeIncrement $increment
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeIncrement $increment): JsonResponse
    {
        parent::isIllegalAttempt([$increment->employee]);

        $this->repository->destroy($increment->id);
        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'amount' => ['required', 'numeric'],
            'increment_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
