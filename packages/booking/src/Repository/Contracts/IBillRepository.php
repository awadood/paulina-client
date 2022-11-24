<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository\Contracts;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IBillRepository
 * @package Paulina\Booking\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBillRepository
{
    /**
     * list all billable bookings on the given date with +/- 1 day for a
     * customer. Billable booking is defined as the payment status is UNPAID
     * and booking state is neither CANCELED nor NO_SHOW_UP
     * 
     * @param int $clientId
     * @param string $agendaDate
     * @param string $contactNumber
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listBillableBookings(int $clientId, string $agendaDate, string $contactNumber): Collection|static;

    /**
     * @param int $clientId
     * @param \App\Models\Booking $booking
     * @param array $data
     */
    public function createBill(int $clientId, User $user, Booking $booking, array $data): void;
}
