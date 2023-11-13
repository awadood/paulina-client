<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\EmployeeDependant;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IDependantRepository;

/**
 * Class DependantController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class DependantController extends Controller
{
    private IDependantRepository $repository;

    public function __construct(IDependantRepository $repository)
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

        $dependant = $this->repository->create($data);

        return response()->json($dependant, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeDependant $dependant
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(EmployeeDependant $dependant): JsonResponse
    {
        parent::isIllegalAttempt([$dependant->employee]);

        return response()->json($dependant);
    }

    /**
     * @param \App\Models\EmployeeDependant $dependant
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(EmployeeDependant $dependant): JsonResponse
    {
        parent::isIllegalAttempt([$dependant->employee]);

        $data = $this->validatedData();
        $this->repository->update($dependant, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmployeeDependant $dependant
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(EmployeeDependant $dependant): JsonResponse
    {
        parent::isIllegalAttempt([$dependant->employee]);

        $this->repository->destroy($dependant->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', new LetterSpaceNumRule()],
            'relationship' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'date_format:Y-m-d'],
            'relationship_start' => ['required', 'date', 'date_format:Y-m-d'],
            'relationship_end' => ['required', 'date', 'date_format:Y-m-d'],
            'alive' => ['required', 'boolean'],
            'employee_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
