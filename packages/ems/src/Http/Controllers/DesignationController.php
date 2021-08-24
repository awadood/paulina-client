<?php
declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\EmployeeDesignation;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IDesignationRepository;

/**
 * Class DesignationController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class DesignationController extends Controller
{
    private IDesignationRepository $repository;

    public function __construct(IDesignationRepository $repository)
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

        $designation = $this->repository->create($data);

        return response()->json($designation, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeDesignation $designation
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(EmployeeDesignation $designation): JsonResponse
    {
        return response()->json($designation);
    }

    /**
     * @param EmployeeDesignation $designation
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(EmployeeDesignation $designation): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($designation, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param EmployeeDesignation $designation
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(EmployeeDesignation $designation): JsonResponse
    {
        $this->repository->destroy($designation->id);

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
