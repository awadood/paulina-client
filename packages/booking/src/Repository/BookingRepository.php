<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository;

use App\Models\Booking;
use App\Models\BookingService;
use App\Models\BookingServiceStatus;
use App\Models\BookingStatus;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Paulina\Booking\Repository\Contracts\IBookingRepository;

/**
 * Class BookingRepository
 * @package Paulina\Booking\Repository
 * @author Abdul Wadood
 */
class BookingRepository implements IBookingRepository
{
    /**
     * @inheritDoc
     */
    public function findBooking($id): ?Booking
    {
        return Booking::find($id);
    }

    /**
     * @inheritDoc
     */
    public function findBookingService($id): ?BookingService
    {
        return BookingService::find($id);
    }

    /**
     * @inheritDoc
     */
    public function listBookingServices(int $clientId, string $date): Collection|static
    {
        return BookingService::with(['service', 'employee', 'booking', 'serviceStatuses'])
            ->where('client_id', $clientId)
            ->where('agenda_date', $date)
            ->orderBy('id')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function createBooking(array $data): Booking
    {
        DB::beginTransaction();
        $booking = Booking::create($data);
        $booking->services()->createMany($data['services']);
        foreach ($booking->services as $service) {
            $service->serviceStatuses()->create([
                'code' => BookingStatus::SCHEDULED,
                'modified_by' => $data['user_id']
            ]);
        }
        DB::commit();

        return $booking;
    }

    /**
     * @inheritDoc
     */
    public function createBookingService(array $data): BookingService
    {
        DB::beginTransaction();
        if (!$data['booking_id']) {
            $data['billing_date'] = $data['agenda_date'];
            $booking = Booking::create($data);
            $data['booking_id'] = $booking->id;
        }

        $bookingService = BookingService::create($data);
        $bookingService->serviceStatuses()->create([
            'code' => BookingStatus::SCHEDULED,
            'modified_by' => $data['user_id']
        ]);
        DB::commit();

        return $bookingService;
    }

    /**
     * @inheritDoc
     */
    public function changePaymentStatus(BookingService $bookingService, string $status, int $modifier): void
    {
        $bookingService->update(['payment_status' => $status]);
    }

    /**
     * @inheritDoc
     */
    public function changeServiceStatus(int $bookingServiceId, string $code, ?string $notes, int $modifier): void
    {
        BookingServiceStatus::create([
            'booking_service_id' => $bookingServiceId,
            'code' => $code,
            'notes' => $notes,
            'modified_by' => $modifier,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function changeSpecialist(
        BookingService $bookingService,
        int $employeeId,
        bool $preferred,
        int $modifier
    ): void {
        $bookingService->update(['employee_id' => $employeeId, 'employee_preferred' => $preferred]);
    }

    /**
     * @inheritDoc
     */
    public function changeTime(BookingService $bookingService, string $start, string $end, int $modifier): void
    {
        $bookingService->update(['start_time' => $start, 'end_time' => $end]);
    }

    /**
     * @inheritDoc
     */
    public function update(BookingService $bookingService, array $data): void
    {
        DB::beginTransaction();

        Booking::where('id', $data['booking_id'])->update(['walked_in' => $data['walked_in']]);

        $bookingService->update([
            'employee_preferred' => $data['employee_preferred'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'reserved_duration' => $data['reserved_duration'],
            'service_id' => $data['service_id'],
        ]);

        Customer::where('id', $data['customer_id'])->update([
            'conditions' => Arr::exists($data, 'notes') ? $data['notes'] : null
        ]);

        DB::commit();
    }

    /**
     * @inheritDoc
     */
    public function updateTimeSlotAndEmployee(BookingService $bookingService, array $data): void
    {
        $bookingService->update($data);
    }
}
