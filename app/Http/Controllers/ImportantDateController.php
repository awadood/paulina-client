<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ImportantDate;
use App\Http\Rules\LetterSpaceNumRule;
use App\Repository\Contracts\IImportantDateRepository;
use Illuminate\Http\JsonResponse;

/**
 * Class ImportantDateController
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
class ImportantDateController extends Controller
{
    private IImportantDateRepository $repository;

    public function __construct(IImportantDateRepository $repository)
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

        $importantDate = $this->repository->create($data);

        return response()->json($importantDate, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ImportantDate $importantDate
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ImportantDate $importantDate): JsonResponse
    {
        return response()->json($importantDate);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(int $id): JsonResponse
    {
        $data = $this->validatedData(true);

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
     * @param bool $update if it is an update request.
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = [
            'title' => ['required', new LetterSpaceNumRule()],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
