<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository\Contracts;

use App\Models\Bill;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class IBillRepository
 * @package Paulina\Booking\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBillRepository
{
    /**
     * lists all billable bookings on the given date with +/- 1 day for a
     * customer. Billable booking is defined as the payment status is UNPAID
     * and booking state is neither CANCELED nor NO_SHOW_UP
     * 
     * @param int $clientId
     * @param string $agendaDate
     * @param int $customerId
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listBillableBookings(int $clientId, string $agendaDate, int $customerId): Collection|static;

    /**
     * checks if the given booking IDs belong to the client and the payment 
     * status is unpaid.
     * 
     * @param int $clientId
     * @param int $customerId
     * @param array $bookingIds
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function findBillableBookings(int $clientId, int $customerId, array $bookingIds): Collection|static;

    /**
     * checks if the given product IDs belong to the client and the products 
     * are in stock.
     * 
     * @param int $clientId
     * @param array $productIds
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function findBillableProducts(int $clientId, array $productIds): Collection|static;

    /**
     * @param array $cashbookData
     * @param array $entriesData
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $stockItemStatuses
     * @return \App\Models\Bill
     */
    public function createBill(
        array $billData,
        array $vouchersData,
        Collection $bookings,
        Collection $stockItemStatuses
    ): Bill;
}
