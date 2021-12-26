<?php
declare(strict_types=1);

namespace Paulina\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\IncomeSource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Paulina\User\Repository\Contracts\IUserRepository;
use Paulina\User\Transformers\UserTransformer;

/**
 * Class UserController
 * @package Paulina\User\Http\Controllers
 * @author Abdul Wadood
 */
class UserController extends Controller
{
    private IUserRepository $repository;

    public function __construct(IUserRepository $repository)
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
        $users = $this->repository->list((int) session('client_id'));
        return response()->json(fractal()->collection($users)->transformWith(new UserTransformer())->toArray());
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

        $user = $this->repository->create($data);

        return response()->json(fractal()->item($user)->transformWith(new UserTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        return response()->json(fractal()->item($user)->transformWith(new UserTransformer())->toArray());
    }

    /**
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(User $user): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($user, $data);

        return response()->json(fractal()->item($user)->transformWith(new UserTransformer())->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(User $user): JsonResponse
    {
        $this->repository->disableIfNotDestroy($user);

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
            'name' => ['required', 'string', 'max:255'],
            'retail_price' => ['required', 'numeric'],
            'cost_price' => ['required', 'numeric'],
            'commission' => ['required', 'numeric'],
            'notes' => ['nullable', 'string', 'max:255'],
            'income_source_code' => ['required', 'in:'.IncomeSource::SALON.','.IncomeSource::SPA],
            'group_id' => ['required', 'integer'],
        ];
        if ($update) {
            $rules['active'] = ['required'];
        }
        return request()->validate($rules);
    }
}
