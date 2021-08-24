<?php
declare(strict_types=1);

namespace Paulina\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\PhoneNumberRule;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;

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

        $customer = $this->repository->create($data);

        return response()->json($customer, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Customer $customer
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Customer $customer): JsonResponse
    {
        return response()->json($customer);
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
     * @param  int $id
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
            'name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', new PhoneNumberRule()],
            'email' => ['email:rfc,dns'],
            'title' => ['string', 'max:255'],
            'dob' => ['date'],
            'nationality' => ['string', 'max:255'],
            'skin_conditions' => ['string', 'max:255'],
            'can_make_appointment' => ['boolean'],
            'notes' => ['string', 'max:255'],
            'group_id' => ['required', 'integer'],
        ];
        return request()->validate($rules);
    }
}
