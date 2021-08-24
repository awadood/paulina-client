<?php
declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\EmployeeEducationLevel;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\IEducationLevelRepository;

/**
 * Class EducationLevelController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class EducationLevelController extends Controller
{
    private IEducationLevelRepository $repository;

    public function __construct(IEducationLevelRepository $repository)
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

        $educationLevel = $this->repository->create($data);

        return response()->json($educationLevel, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmployeeEducationLevel $educationLevel
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(EmployeeEducationLevel $educationLevel): JsonResponse
    {
        return response()->json($educationLevel);
    }

    /**
     * @param EmployeeEducationLevel $educationLevel
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(EmployeeEducationLevel $educationLevel): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($educationLevel, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param EmployeeEducationLevel $educationLevel
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(EmployeeEducationLevel $educationLevel): JsonResponse
    {
        $this->repository->destroy($educationLevel->id);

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
