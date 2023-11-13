<?php

declare(strict_types=1);

namespace Paulina\Marketing\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\MarketingProject;
use Illuminate\Http\JsonResponse;
use Paulina\Marketing\Repository\Contracts\IProjectRepository;

/**
 * Class ProjectController
 * @package Paulina\Marketing\Http\Controllers
 * @author Abdul Wadood
 */
class ProjectController extends Controller
{
    private IProjectRepository $repository;

    public function __construct(IProjectRepository $repository)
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

        $project = $this->repository->create($data);

        return response()->json($project, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\MarketingProject $project
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(MarketingProject $project): JsonResponse
    {
        return response()->json($project);
    }

    /**
     * @param \App\Models\MarketingProject $project
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(MarketingProject $project): JsonResponse
    {
        $data = $this->validatedData();

        $this->repository->update($project, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\MarketingProject $project
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(MarketingProject $project): JsonResponse
    {
        $this->repository->destroy($project->id);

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
            'notes' => ['required', 'string'],
            'total_expense' => ['required', 'decimal', 'max:255'],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
        ];
        return request()->validate($rules);
    }
}
