<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingState;
use App\Models\PaymentStatus;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Paulina\Booking\Http\Requests\BookingRequest;
use Paulina\Booking\Http\Requests\PaymentStatusRequest;
use Paulina\Booking\Http\Requests\ResourceChangeRequest;
use Paulina\Booking\Http\Requests\StateChangeRequest;
use Paulina\Booking\Repository\Contracts\IBookingRepository;
use Paulina\Booking\Service\AgendaService;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;

/**
 * Class BookingController
 * @package Paulina\Booking\Http\Controllers
 * @author Abdul Wadood
 */
class BookingController extends Controller
{
    private AgendaService $agendaService;

    private IBookingRepository $repository;

    private ICustomerRepository $customerRepository;

    public function __construct(IBookingRepository $repository, ICustomerRepository $customerRepository, AgendaService $service)
    {
        $this->repository = $repository;
        $this->customerRepository = $customerRepository;
        $this->agendaService = $service;
    }

    /**
     * Display a listing of bookings of the given date. If date is not given then today's bookings are returned.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function agenda(): JsonResponse
    {
        $tz = request()->session()->get('config')['TIME_ZONE'] ?? config('app.timezone');
        $today = (new Carbon())->timezone($tz)->toDateString();
        $rule = ['agenda_date' => 'date_format:Y-m-d'];
        $date = request('agenda_date') ? request()->validate($rule) : ['agenda_date' => $today];

        $bookings = $this->repository->listBookings((int) session('client_id'), $date['agenda_date']);
        $bookings = fractal()->collection($bookings)->transformWith(new BookingTransformer());

        return response()->json($bookings->toArray());
    }

    /**
     * Store a newly created booking in storage.
     *
     * @param \Paulina\Booking\Http\Requests\BookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(BookingRequest $request): JsonResponse
    {
        $user = auth()->user();
        $data = $request->validated();
        $data['payment_status'] = $data['payment_status'] ?? PaymentStatus::UNPAID;
        $data['current_state'] = $data['current_state'] ?? BookingState::SCHEDULED;
        $data['user_id'] = $user->id;
        $data['client_id'] = session('client_id');

        $customer = null;
        if (Arr::has($data, 'customer_id')) {
            $customer = $this->customerRepository->find($data['customer_id']);
        } else {
            $customer = $this->customerRepository->create([
                'name' => $data['customer_name'],
                'contact_number' => $data['contact_number'],
                'client_id' => $data['client_id'],
            ]);
        }

        $data['customer_id'] = $customer->id;
        $data['customer_name'] = $customer->name;
        $data['contact_number'] = $customer->contact_number;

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
        return response()->json(fractal()->item($booking)->transformWith(new BookingTransformer())->toArray());
    }

    /**
     * Updates the booking's data partially not all the fields
     * 
     * @param \App\Models\BookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(BookingRequest $request, Booking $booking): JsonResponse
    {
        $data = $request->validated();

        $this->repository->update($booking, $data);

        return response()->json(fractal()->item($booking)->transformWith(new BookingTransformer())->toArray());
    }

    /**
     * Updates the time slots and employee
     * 
     * @param \App\Models\ResourceChangeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTimeSlotAndEmployee(ResourceChangeRequest $request, Booking $booking): JsonResponse
    {
        $data = $request->validated();

        $this->repository->update($booking, $data);

        return response()->json(fractal()->item($booking)->transformWith(new BookingTransformer())->toArray());
    }

    /**
     * Changes state of the booking.
     *
     * @param \Paulina\Booking\Http\Requests\StateChangeRequest $request
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateBookingState(StateChangeRequest $request, Booking $booking): JsonResponse
    {
        $data = $request->validated();
        $data['modified_by'] = session('user_id');

        $this->agendaService->updateBookingState($booking, $data);

        return response()->json(fractal()->item($booking)->transformWith(new BookingTransformer())->toArray());
    }

    /**
     * Changes payment status of the booking.
     *
     * @param \Paulina\Booking\Http\Requests\PaymentStatusRequest $request
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePaymentStatus(PaymentStatusRequest $request, Booking $booking): JsonResponse
    {
        $data = $request->validated();

        $this->repository->update($booking, $data);

        return response()->json(fractal()->item($booking)->transformWith(new BookingTransformer())->toArray());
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
}
