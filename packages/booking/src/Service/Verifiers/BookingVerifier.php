<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use Illuminate\Database\Eloquent\Collection;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Ensures the services belong to the client. It ensures the services are
 * are billable. A service is a billable if the payment status is unpaid.
 * If the number of <var>$services</var> is not equal to that of found in
 * database, then, BillableNotFoundException is thrown.
 *
 * @package Paulina\Booking\Service\Verifiers
 * @author Abdul Wadood
 */
class BookingVerifier
{
    private IBillRepository $billRepository;

    public function __construct(IBillRepository $billRepository)
    {
        $this->billRepository = $billRepository;
    }

    /**
     * Ensures the bookings belong to the client. It ensures the bookings are
     * are billable. A service is a billable if the payment status is unpaid.
     * If the number of <var>$bookingsToBill</var> is not equal to that of found
     * in database, then, BillableNotFoundException is thrown.
     * 
     * @param int $clientId
     * @param int $customerId
     * @return \Illuminate\Database\Eloquent\Collection the billable bookings
     * @throws \Paulina\Boooking\Exceptions\BillableNotFoundException
     */
    public function verify(int $clientId, int $customerId, array $bookingsToBill): Collection
    {
        if (count($bookingsToBill) === 0) return new Collection([]);

        $bookingIds = collect($bookingsToBill)->pluck('booking_id')->all();

        //find valid billables
        $bookings = $this->billRepository->findBillableBookings($clientId, $customerId, $bookingIds);

        if ($bookings->count() !== count($bookingsToBill)) {
            throw new BillableNotFoundException(trans('system.bill.invalid_services'));
        }

        return $bookings;
    }
}
