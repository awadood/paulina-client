<?php
declare(strict_types=1);

namespace Paulina\Expense\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Paulina\Expense\Repository\Contracts\IExpenseRepository;

/**
 * Class ExpenseController
 * @package Paulina\Expense\Http\Controllers
 * @author Abdul Wadood
 */
class ExpenseController extends Controller
{
    private IExpenseRepository $repository;

    public function __construct(IExpenseRepository $repository)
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

        $expense = $this->repository->create($data);

        return response()->json($expense, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Expense $expense
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Expense $expense): JsonResponse
    {
        return response()->json($expense);
    }

    /**
     * @param \App\Models\Expense $expense
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Expense $expense): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($expense, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Expense $expense
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Expense $expense): JsonResponse
    {
        $this->repository->destroy($expense->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        $rules = [
            'name' => ['required', new LetterSpaceNumRule()],
            'description' => ['required', 'string', 'max:255'],
        ];
        return request()->validate($rules);
    }
}
