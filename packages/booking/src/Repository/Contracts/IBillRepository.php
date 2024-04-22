<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository\Contracts;

use App\Models\Bill;
use App\Models\BillRefund;
use App\Models\Discount;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Collection;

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
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function listBillableBookings(int $clientId, string $agendaDate, int $customerId): Collection;

    /**
     * checks if the given booking IDs belong to the client and the payment 
     * status is unpaid.
     * 
     * @param int $clientId
     * @param int $customerId
     * @param array $bookingIds
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findBillableBookings(int $clientId, int $customerId, array $bookingIds): Collection;

    /**
     * lists the generated bills either closed or open or canceled bills. Note
     * that a bill is open if isClosed and isCanceled both equal false. If
     * isClosed equals true then the value of isCanceled becomes meaningless.
     * 
     * @param int $clientId
     * @param int $customerId
     * @param array $bookingIds
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function listBills(int $clientId, bool $isClosed, bool $isCanceled = null): Collection;

    /**
     * checks if the given product IDs belong to the client and the products 
     * are in stock.
     * 
     * @param int $clientId
     * @param array $productIds
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findBillableProducts(int $clientId, array $productIds): Collection;

    /**
     * checks if the given discount ID belong to the client and is active
     *
     * @param int $clientId
     * @param int $discountId
     * @return \App\Models\Discount|null
     */
    public function findApplicableDiscount(int $clientId, int $discountId): ?Discount;

    /**
     * checks if the given promotion ID belong to the client.
     *
     * @param int $clientId
     * @param int $promotionId
     * @return \App\Models\Promotion|null
     */
    public function findApplicablePromotion(int $clientId, int $promotionId): ?Promotion;

    /**
     * finds the all the tax rates for all the active tax rules. There should
     * be a way to make use of tax classes. As of now, tax classes are ignored.
     *
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findApplicableTaxRates(int $clientId): Collection;

    /**
     * finds the all the journals and their entries for the given bill id.
     *
     * @param int $clientId
     * @param int $billId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findJournals(int $billId): Collection;

    /**
     * finds bill with its refunds and customer arrears. It ensures the bill
     * belongs to the client.
     * 
     * @param int $clientId
     * @param int $billId
     * @return \App\Models\Bill|null
     */
    public function findBill(int $clientId, int $billId): ?Bill;

    /**
     * @param array $billData
     * @param array $vouchersData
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

    /**
     * Marks the bill as canceled and updates the notes for canceling bill.
     *
     * @param \App\Models\Bill $bill
     * @param string $reason
     * @return \App\Models\Bill
     */
    public function cancelOpenBill(Bill $bill, string $reason): Bill;

    /**
     * Marks the bill as canceled and updates the notes for canceling the
     * bill. It also reverses the account transactions.
     *
     * @param \App\Models\Bill $bill
     * @param array $vouchersData
     * @return \App\Models\Bill
     */
    public function cancelClosedBill(Bill $bill, array $vouchersData, string $reason): Bill;

    /**
     * @param array $billData
     * @param array $vouchersData
     * @param array $bookings
     * @param array $stockItemStatuses
     * @return \App\Models\BillRefund
     */
    public function refund(array $billData, array $voucherData, array $bookings, array $stockItemStatuses): BillRefund;
}
