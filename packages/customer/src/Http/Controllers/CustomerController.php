<?php

declare(strict_types=1);

namespace Paulina\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\PhoneNumberRule;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;
use Paulina\Customer\Transformers\CustomerTransformer;

/**
 * Class CustomerController
 * @package Paulina\Customer\Http\Controllers
 * @author Abdul Wadood
 */
class CustomerController extends Controller
{
    private ICustomerRepository $repository;

    public function __construct(ICustomerRepository $repository)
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
        $customers = $this->repository->list((int)session('client_id'));
        return response()->json(fractal()->collection($customers)->transformWith(new CustomerTransformer())->toArray());
    }

    /**
     * search customer.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(): JsonResponse
    {
        $data = request()->validate([
            'name' => ['nullable', 'string', 'min:3'],
            'contact_number' => ['nullable', 'string', 'min:3'],
        ]);

        if (count($data) === 0) {
            return response()->json([]);
        }

        $criteria = [];
        foreach ($data as $column => $query) {
            $criteria[] = ['col' => $column, 'op' => 'like', 'value' => '%' . $query . '%'];
        }

        $customers = $this->repository->search((int)session('client_id'), $criteria);
        return response()->json(fractal()->collection($customers)->transformWith(new CustomerTransformer())->toArray());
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

        $customer = $this->repository->create($data);

        return response()->json(fractal()->item($customer)->transformWith(new CustomerTransformer())->toArray(), 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Customer $customer): JsonResponse
    {
        return response()->json(fractal()->item($customer)->transformWith(new CustomerTransformer())->toArray());
    }

    /**
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Customer $customer): JsonResponse
    {
        $data = $this->validatedData(true);

        $this->repository->update($customer, $data);

        return response()->json(fractal()->item($customer)->transformWith(new CustomerTransformer())->toArray(), 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $this->repository->disableIfNotDestroy($customer);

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
            'contact_number' => ['required', new PhoneNumberRule()],
            'email' => ['nullable', 'email:rfc,dns'],
            'profession' => ['nullable', 'string', 'max:255'],
            'dob' => ['nullable', 'date'],
            'nationality' => ['nullable', 'string', 'max:255'],
            'booking_allowed' => ['boolean'],
            'conditions' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:255'],
            'group_id' => ['required', 'integer'],
        ];
        if ($update) {
            $rules['id'] = ['required', 'integer'];
        }
        return request()->validate($rules);
    }
}
