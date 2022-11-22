<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository\Contracts;

use App\Models\Booking;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IBookingRepository
 * @package Paulina\Booking\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBookingRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listBookings(int $clientId, string $date): Collection|static;

    /**
     * @param array $data
     * @return \App\Models\Booking
     */
    public function create(array $data): Booking;

    /**
     * It updates given fields of booking.
     * 
     * @param \App\Models\Booking $booking
     * @param array $data
     */
    public function update(Booking $booking, array $data): void;

    /**
     * It adds a new the booking status of a booking service
     *
     * @param \App\Models\Booking $booking
     * @param array $data
     */
    public function updateBookingState(Booking $booking, array $data): void;
}
