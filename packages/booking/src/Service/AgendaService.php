<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Booking;
use Paulina\Booking\Repository\BookingRepository;

/**
 * Class AgendaService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class AgendaService
{
    private BookingRepository $repository;

    public function __construct(BookingRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * It adds a new booking status of an booking service
     *
     * @param Booking $booking
     * @param string $statusCode
     * @param string|null $notes
     * @param int $modifier
     */
    public function updateBookingState(Booking $booking, array $data): void
    {
        // do not insert a new record into BookingStatus if the current state is same as given.
        if ($booking->current_state !== $data['state_code']) {
            $this->repository->updateBookingState($booking, $data);
        }
    }
}
