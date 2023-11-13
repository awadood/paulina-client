<?php

declare(strict_types=1);

namespace Paulina\Ems\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\Leave;
use Illuminate\Http\JsonResponse;
use Paulina\Ems\Repository\Contracts\ILeaveRepository;

/**
 * Class LeaveController
 * @package Paulina\Ems\Http\Controllers
 * @author Abdul Wadood
 */
class LeaveController extends Controller
{
    private ILeaveRepository $repository;

    public function __construct(ILeaveRepository $repository)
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

        $leave = $this->repository->create($data);

        return response()->json($leave, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Leave $leave
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Leave $leave): JsonResponse
    {
        return response()->json($leave);
    }

    /**
     * @param Leave $leave
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Leave $leave): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($leave, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Leave $leave
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Leave $leave): JsonResponse
    {
        $this->repository->destroy($leave->id);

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
            'allowed_leaves' => ['required', 'integer', 'max:90'],
        ];
        return request()->validate($rules);
    }
}
