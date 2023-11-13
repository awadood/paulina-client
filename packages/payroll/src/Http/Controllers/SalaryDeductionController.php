<?php

declare(strict_types=1);

namespace Paulina\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\SalaryDeduction;
use Illuminate\Http\JsonResponse;
use Paulina\Payroll\Repository\Contracts\ISalaryDeductionRepository;

/**
 * Class SalaryDeductionController
 * @package Paulina\Payroll\Http\Controllers
 * @author Abdul Wadood
 */
class SalaryDeductionController extends Controller
{
    private ISalaryDeductionRepository $repository;

    public function __construct(ISalaryDeductionRepository $repository)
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

        $salaryDeduction = $this->repository->create($data);

        return response()->json($salaryDeduction, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\SalaryDeduction $salaryDeduction
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(SalaryDeduction $salaryDeduction): JsonResponse
    {
        return response()->json($salaryDeduction);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(int $id): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($id, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->repository->destroy($id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'title' => ['required', new LetterSpaceNumRule()],
            'gratuity' => ['required', 'boolean'],
        ];
        return request()->validate($rules);
    }
}
