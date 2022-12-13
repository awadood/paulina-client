<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Paulina\Booking\Http\Requests\BillRequest;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Booking\Service\BillingService;
use Paulina\Booking\Transformers\BookingTransformer;

/**
 * Class BillController
 * @package Paulina\Booking\Http\Controllers
 * @author Abdul Wadood
 */
class BillController extends Controller
{
    private BillingService $service;

    private IBillRepository $repository;

    public function __construct(BillingService $service, IBillRepository $repository)
    {
        $this->service = $service;
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    // public function index(): JsonResponse
    // {
    //     return response()->json([], 201);
    // }

    /**
     * Creates bill for a customer.
     *
     * @param \Paulina\Booking\Http\Requests\BillRequest $request
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(BillRequest $request, Customer $customer): JsonResponse
    {
        $cashbook = $this->service->createBill((int) session('client_id'), auth()->user(), $customer, $request->validated());

        return response()->json($cashbook, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    // public function show(Booking $booking): JsonResponse
    // {
    //     return response()->json($booking);
    // }

    /**
     * Display all the bookings which are due to be billed. If the date is not
     * given then today's date is chosen.
     *
     * @param string $agendaDate
     * @param int $customerId
     * @return \Illuminate\Http\JsonResponse
     */
    public function showBillables(string $agendaDate, int $customerId): JsonResponse
    {
        $bookings = $this->repository->listBillableBookings((int) session('client_id'), $agendaDate, $customerId);

        return response()->json(fractal()->item($bookings)->transformWith(new BookingTransformer())->toArray());
    }

    /**
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    // public function update(Booking $booking): JsonResponse
    // {
    //     $data = $this->validatedData();

    //     $this->repository->update($booking, $data);

    //     return response()->json([], 204);
    // }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    // public function destroy(Booking $booking): JsonResponse
    // {
    //     $this->repository->destroy($booking->id);

    //     return response()->json([], 204);
    // }
}
