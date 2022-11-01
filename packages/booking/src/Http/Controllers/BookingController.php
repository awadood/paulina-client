<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingPaymentStatus;
use App\Models\BookingService;
use App\Models\BookingStatus;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Paulina\Booking\Http\Requests\BookingRequest;
use Paulina\Booking\Http\Requests\BookingServiceRequest;
use Paulina\Booking\Http\Requests\BookingTimeRequest;
use Paulina\Booking\Http\Requests\PaymentStatusRequest;
use Paulina\Booking\Http\Requests\ServiceStatusRequest;
use Paulina\Booking\Http\Requests\SpecialistRequest;
use Paulina\Booking\Repository\Contracts\IBookingRepository;
use Paulina\Booking\Transformers\BookingServiceTransformer;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;

/**
 * Class BookingController
 * @package Paulina\Booking\Http\Controllers
 * @author Abdul Wadood
 */
class BookingController extends Controller
{
    private IBookingRepository $repository;

    private ICustomerRepository $customerRepository;

    public function __construct(IBookingRepository $repository, ICustomerRepository $customerRepository)
    {
        $this->repository = $repository;
        $this->customerRepository = $customerRepository;
    }

    /**
     * Display a listing of bookings of the given date. If date is not given then today's bookings are returned.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function agenda(): JsonResponse
    {
        $rule = ['agenda_date' => 'date_format:Y-m-d'];
        $date = request('agenda_date') ? request()->validate($rule) : ['agenda_date' => (new Carbon())->toDateString()];

        $services = $this->repository->listBookingServices((int) session('client_id'), $date['agenda_date']);
        $services = fractal()->collection($services)->transformWith(new BookingServiceTransformer());

        return response()->json($services->toArray());
    }

    /**
     * Store a new booking along with its all booking services. It is
     * developed for bulk insertion of services. Not for producton.
     *
     * @param \Paulina\Booking\Http\Requests\BookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createBooking(BookingRequest $request): JsonResponse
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

        $booking = $this->repository->createBooking($data);
        $booking = fractal()->item($booking)->transformWith(new BookingTransformer())->toArray();

        return response()->json($booking, 201);
    }

    /**
     * Store a new booking along with its all booking services. It is
     * developed for bulk insertion of services. Not for producton.
     *
     * @param \Paulina\Booking\Http\Requests\BookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(BookingServiceRequest $request): JsonResponse
    {
        $data = $request->all();
        $user = auth()->user();
        $customer = $this->customerRepository->find($data['customer_id']);
        $data['customer_name'] = $customer->name;
        $data['contact_number'] = $customer->contact_number;
        $data['payment_status'] = $data['payment_status'] ?? BookingPaymentStatus::UNPAID;
        $data['status'] = $data['status'] ?? BookingStatus::SCHEDULED;
        $data['user_id'] = $user->id;
        $data['client_id'] = session('client_id');

        $service = $this->repository->createBookingService($data);
        $service = fractal()->item($service)->transformWith(new BookingServiceTransformer())->toArray();

        return response()->json($service, 201);
    }

    /**
     * Changes payment status of the booking service.
     *
     * @param \Paulina\Booking\Http\Requests\PaymentStatusRequest $request
     * @param \App\Models\BookingService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePaymentStatus(PaymentStatusRequest $request, BookingService $service): JsonResponse
    {
        $this->repository->changePaymentStatus($service, $request->status, session('user_id'));
        return response()->json();
    }

    /**
     * Changes status of the booking service.
     *
     * @param \Paulina\Booking\Http\Requests\ServiceStatusRequest $request
     * @param \App\Models\BookingService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeServiceStatus(ServiceStatusRequest $request, BookingService $service): JsonResponse
    {
        $this->repository->changeServiceStatus($service->id, $request->status, $request->notes, session('user_id'));
        return response()->json();
    }

    /**
     * Changes employee of the booking service.
     *
     * @param \Paulina\Booking\Http\Requests\SpecialistRequest $request
     * @param \App\Models\BookingService $service
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function changeSpecialist(SpecialistRequest $request, BookingService $service): JsonResponse
    {
        $employee = Employee::findOrFail($request->employee_id);
        parent::isIllegalAttempt($employee);

        $this->repository->changeSpecialist(
            $service,
            $request->employee_id,
            $request->employee_preferred,
            session('user_id'),
        );
        return response()->json();
    }

    /**
     * Changes booking time of the booking service.
     *
     * @param \Paulina\Booking\Http\Requests\BookingTimeRequest $request
     * @param \App\Models\BookingService $service
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeBookingTime(BookingTimeRequest $request, BookingService $service): JsonResponse
    {
        $this->repository->changeTime($service, $request->start_time, $request->end_time, session('user_id'));
        return response()->json();
    }

    /**
     * provides with the data after applying all validations.
     * @return array
     */
    private function validatedData(): array
    {
        return [];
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
}
