<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IDepartmentRepository;

/**
 * Class DepartmentController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class DepartmentController extends Controller
{
    private IDepartmentRepository $repository;

    public function __construct(IDepartmentRepository $repository)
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

        $department = $this->repository->create($data);

        return response()->json($department, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Department $department
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Department $department): JsonResponse
    {
        return response()->json($department);
    }

    /**
     * @param Department $department
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Department $department): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($department, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Department $department
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Department $department): JsonResponse
    {
        $this->repository->destroy($department->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255', new LetterSpaceNumRule()],
        ];
        return request()->validate($rules);
    }
}
