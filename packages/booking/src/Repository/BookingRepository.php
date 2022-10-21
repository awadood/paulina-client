<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository;

use App\Models\Booking;
use App\Models\BookingService;
use App\Models\BookingServiceStatus;
use App\Models\BookingStatus;
use Illuminate\Database\Eloquent\Collection;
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
    public function listBookings(int $clientId, string $date): Collection|static
    {
        return BookingService::where('client_id', $clientId)
            ->where('agenda_date', $date)
            ->orderBy('id')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function create(array $data): Booking
    {
        DB::beginTransaction();
        $booking = Booking::create($data);
        $booking->services()->createMany($data['services']);
        foreach ($booking->services as $service) {
            $service->serviceStatuses()->create([
                'status' => BookingStatus::SCHEDULED,
                'modified_by' => $data['user_id']
            ]);
        }
        DB::commit();

        return $booking;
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
    public function changeServiceStatus(int $bookingServiceId, string $status, ?string $notes, int $modifier): void
    {
        BookingServiceStatus::create([
            'booking_service_id' => $bookingServiceId,
            'status' => $status,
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
    public function update(Booking $booking, array $data): void
    {
        $booking->update($data);
    }
}
