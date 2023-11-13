<?php

declare(strict_types=1);

namespace Paulina\Dcs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\DocumentType;
use Illuminate\Http\JsonResponse;
use Paulina\Dcs\Repository\Contracts\IDocTypeRepository;
use Paulina\Dcs\Transformers\DocTypeTransformer;

/**
 * Class DocTypeController
 * @package Paulina\Dcs\Http\Controllers
 * @author Abdul Wadood
 */
class DocTypeController extends Controller
{
    private IDocTypeRepository $repository;

    public function __construct(IDocTypeRepository $repository)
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
        $dates = $this->repository->list((int) session('client_id'));
        return response()->json(
            fractal()->collection($dates)->transformWith(new DocTypeTransformer())->toArray()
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

        $documentType = $this->repository->create($data);

        return response()->json(
            fractal()->item($documentType)->transformWith(new DocTypeTransformer())->toArray(),
            201
        );
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\DocumentType $documentType
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(DocumentType $documentType): JsonResponse
    {
        return response()->json(
            fractal()->item($documentType)->transformWith(new DocTypeTransformer())->toArray()
        );
    }

    /**
     * @param \App\Models\DocumentType $documentType
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(DocumentType $documentType): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($documentType, $data);

        return response()->json(
            fractal()->item($documentType)->transformWith(new DocTypeTransformer())->toArray()
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\DocumentType $documentType
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(DocumentType $documentType): JsonResponse
    {
        $this->repository->disableIfNotDestroy($documentType);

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
