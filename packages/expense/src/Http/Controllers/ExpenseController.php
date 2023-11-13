<?php

declare(strict_types=1);

namespace Paulina\Expense\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Paulina\Expense\Repository\Contracts\IExpenseRepository;
use Paulina\Expense\Transformers\ExpenseTransformer;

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
        $expenses = $this->repository->list((int)session('client_id'));
        return response()->json(
            fractal()->collection($expenses)->transformWith(new ExpenseTransformer())->toArray()
        );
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

        return response()->json(fractal()->item($expense)->transformWith(new ExpenseTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Expense $expense
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Expense $expense): JsonResponse
    {
        return response()->json(fractal()->item($expense)->transformWith(new ExpenseTransformer())->toArray());
    }

    /**
     * @param \App\Models\Expense $expense
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Expense $expense): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($expense, $data);

        return response()->json(fractal()->item($expense)->transformWith(new ExpenseTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Expense $expense
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(Expense $expense): JsonResponse
    {
        $this->repository->disableIfNotDestroy($expense);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param bool $update
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = [
            'name' => ['required', new LetterSpaceNumRule()],
            'description' => ['required', 'string', 'max:255'],
        ];
        $uniqueRule = Rule::unique(Expense::class)->where(function ($query) {
            return $query->where('client_id', session('client_id'));
        });
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
            $uniqueRule = $uniqueRule->ignore(request('id'));
        }
        $rules['name'][] = $uniqueRule;
        return request()->validate($rules);
    }
}
