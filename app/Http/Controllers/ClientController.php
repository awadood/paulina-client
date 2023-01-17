<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ClientOutlet;
use App\Repository\Contracts\IClientRepository;
use App\Http\Rules\PhoneNumberRule;
use Illuminate\Http\JsonResponse;

/**
 * Class ClientController
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
class ClientController extends Controller
{
    private IClientRepository $repository;

    public function __construct(IClientRepository $repository)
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

        $branch = $this->repository->create($data);

        return response()->json($branch, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\ClientOutlet $clientOutlet
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ClientOutlet $clientOutlet): JsonResponse
    {
        return response()->json($clientOutlet);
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
     *
     * @param bool $update if it is an update request.
     * @return array
     */
    private function validatedData(bool $update = false): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'office' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'postcode' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country_code' => ['required', 'string', 'size:2'],
            'phone_number' => ['required', new PhoneNumberRule()],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
