<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeBonus;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IBonusRepository;

/**
 * Class BonusController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class BonusController extends Controller
{
    private IBonusRepository $repository;

    public function __construct(IBonusRepository $repository)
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

        $bonus = $this->repository->create($data);

        return response()->json($bonus, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeBonus $bonus
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeBonus $bonus): JsonResponse
    {
        parent::isIllegalAttempt([$bonus->employee]);

        return response()->json($bonus);
    }

    /**
     * @param \App\Models\EmployeeBonus $bonus
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeBonus $bonus): JsonResponse
    {
        parent::isIllegalAttempt([$bonus->employee]);

        $data = $this->validatedData();
        $this->repository->update($bonus, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeBonus $bonus
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeBonus $bonus): JsonResponse
    {
        parent::isIllegalAttempt([$bonus->employee]);

        $this->repository->destroy($bonus->id);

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
            'bonus_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
