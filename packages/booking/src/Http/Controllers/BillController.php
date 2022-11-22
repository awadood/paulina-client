<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Paulina\Booking\Http\Requests\BookingRequest;
use Paulina\Booking\Http\Requests\BillRequest;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Booking\Transformers\BookingTransformer;

/**
 * Class BillController
 * @package Paulina\Booking\Http\Controllers
 * @author Abdul Wadood
 */
class BillController extends Controller
{
    private IBillRepository $repository;

    public function __construct(IBillRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Generates bill for the given booking.
     *
     * @param \Paulina\Booking\Http\Requests\BillRequest $request
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function createBill(BillRequest $request, Booking $booking): JsonResponse
    {
        parent::isIllegalAttempt($booking);

        $this->repository->createBill((int) session('client_id'), auth()->user(), $booking, $request->all());

        return response()->json([], 201);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Paulina\Booking\Http\Requests\BookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(BookingRequest $request): JsonResponse
    {
        $data = $request->all();
        $user = auth()->user();
        $customer = $this->customerRepository->find($data['customer_id']);
        $data['customer_name'] = $customer->name;
        $data['contact_number'] = $customer->contact_number;
        $data['user_id'] = $user->id;
        $data['client_id'] = session('client_id');
        foreach ($data['services'] as $key => $service) {
            $data['services'][$key]['client_id'] = $data['client_id'];
        }

        $booking = $this->repository->create($data);
        $booking = fractal()->item($booking)->transformWith(new BookingTransformer())->toArray();

        return response()->json($booking, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Booking $booking): JsonResponse
    {
        return response()->json($booking);
    }

    /**
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Booking $booking): JsonResponse
    {
        $data = $this->validatedData(); //TODO whether to keep this method or not.

        $this->repository->update($booking, $data);

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Booking $booking): JsonResponse
    {
        $this->repository->destroy($booking->id);

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        return [];
    }
}
