<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeGratuityDemand;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IGratuityDemandRepository;

/**
 * Class GratuityDemandController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class GratuityDemandController extends Controller
{
    private IGratuityDemandRepository $repository;

    public function __construct(IGratuityDemandRepository $repository)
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

        $gratuityDemand = $this->repository->create($data);

        return response()->json($gratuityDemand, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeGratuityDemand $gratuityDemand
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeGratuityDemand $gratuityDemand): JsonResponse
    {
        parent::isIllegalAttempt([$gratuityDemand->employee]);

        return response()->json($gratuityDemand);
    }

    /**
     * @param \App\Models\EmployeeGratuityDemand $gratuityDemand
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeGratuityDemand $gratuityDemand): JsonResponse
    {
        parent::isIllegalAttempt([$gratuityDemand->employee]);

        $data = $this->validatedData();
        $this->repository->update($gratuityDemand, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeGratuityDemand $gratuityDemand
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeGratuityDemand $gratuityDemand): JsonResponse
    {
        parent::isIllegalAttempt([$gratuityDemand->employee]);

        $this->repository->destroy($gratuityDemand->id);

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
            'demanded_at' => ['required', 'date', 'date_format:Y-m-d'],
            'reason' => ['string'],
            'approved_by_manager' => ['required', 'boolean'],
            'amount_approved_by_manager' => ['required', 'numeric'],
            'approved_by_owner' => ['required', 'boolean'],
            'amount_approved_by_owner' => ['required', 'numeric'],
            'deduction_per_month' => ['required', 'numeric'],
            'total_installments' => ['required', 'integer'],
            'manager_approved_at' => ['date', 'date_format:Y-m-d H:i:s'],
            'owner_approved_at' => ['date', 'date_format:Y-m-d H:i:s'],
            'service_duration_in_months' => ['required', 'integer'],
            'pending_loan' => ['required', 'numeric'],
            'can_avail_upto' => ['required', 'numeric'],
            'total_gratuity_amount' => ['required', 'numeric'],
            'manager_id' => ['required', 'integer'],
            'owner_id' => ['required', 'integer'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
