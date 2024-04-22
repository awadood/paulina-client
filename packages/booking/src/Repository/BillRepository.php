<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository;

use App\Models\Bill;
use App\Models\BillRefund;
use App\Models\Booking;
use App\Models\BookingState;
use App\Models\Journal;
use App\Models\Discount;
use App\Models\PaymentStatus;
use App\Models\ProductStock;
use App\Models\ProductStockItemStatus;
use App\Models\Promotion;
use App\Models\TaxRate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Class BillRepository
 *
 * @package Paulina\Booking\Repository
 * @author Abdul Wadood
 */
class BillRepository implements IBillRepository
{
    /**
     * @inheritDoc
     */
    public function listBills(int $clientId, bool $isClosed, bool $isCanceled = null): Collection
    {
        $builder = Bill::with('customer')->where('client_id', $clientId)->where('is_closed', $isClosed);
        if ($isClosed) {
            $builder->latest('updated_at')->take(10);
        } else {
            $builder->where('is_canceled', $isCanceled ?? false);
        }
        return $builder->orderBy('billing_date', 'desc')->get();
    }

    /**
     * @inheritDoc
     */
    public function listBillableBookings(int $clientId, string $agendaDate, int $customerId): Collection
    {
        $from = Carbon::createFromFormat('Y-m-d', $agendaDate)->toDateString();
        $to = Carbon::createFromFormat('Y-m-d', $agendaDate)->toDateString();
        return Booking::with(['service', 'employee', 'customer'])
            ->where('client_id', $clientId)
            ->whereBetween('agenda_date', [$from, $to])
            ->where('customer_id', $customerId)
            ->where('payment_status', PaymentStatus::UNPAID)
            ->where('current_state', '<>', BookingState::CANCELED)
            ->where('current_state', '<>', BookingState::NO_SHOW_UP)
            ->orderBy('id')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function findBillableBookings(int $clientId, int $customerId, array $bookingIds): Collection
    {
        return Booking::with(['service', 'employee', 'customer'])
            ->whereIn('id', $bookingIds)
            ->where('client_id', $clientId)
            ->where('payment_status', PaymentStatus::UNPAID)
            ->where('customer_id', $customerId)
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function findBillableProducts(int $clientId, array $productIds): Collection
    {
        $stock = ProductStock::where('client_id', $clientId)->first();
        return ProductStockItemStatus::with('product')
            ->whereIn('product_id', $productIds)
            ->where('product_stock_id', $stock->id)
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function findApplicableDiscount(int $clientId, int $discountId): ?Discount
    {
        return Discount::where('id', $discountId)->where('client_id', $clientId)->where('active', true)->get()->first();
    }

    /**
     * @inheritDoc
     */
    public function findApplicablePromotion(int $clientId, int $promotionId): ?Promotion
    {
        return Promotion::where('id', $promotionId)->where('client_id', $clientId)->where('active', true)->get()->first();
    }

    /**
     * @inheritDoc
     */
    public function findApplicableTaxRates(int $clientId): Collection
    {
        /*
         * the tax rules and classes are not available for end-user for now. In
         * future, GUIs for tax rules and class may be provided. As of now, it is
         * assumed that each client has one rule by default, and all the tax rates
         * are retrieved based on that rule
         */
        return TaxRate::select('tax_rates.*')
            ->join('tax_calculations', 'tax_rates.id', '=', 'tax_calculations.tax_rate_id')
            ->join('tax_rules', 'tax_calculations.tax_rule_id', '=', 'tax_rules.id')
            ->where('tax_rules.client_id', $clientId)
            ->where('tax_rules.active', true)
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function findJournals(int $billId): Collection
    {
        return Journal::with('entries')->where('bill_id', $billId)->orderBy('id')->get();
    }

    /**
     * @inheritDoc
     */
    public function findBill(int $clientId, int $billId): ?Bill
    {
        return Bill::with('refunds')->where('client_id', $clientId)->where('id', $billId)->first();
    }

    /**
     * @inheritDoc
     */
    public function createBill(array $billData, array $vouchersData, Collection $bookings, Collection $stockItemStatuses): Bill
    {
        DB::beginTransaction();

        /** @var \App\Models\Bill $bill */
        $bill = Bill::create($billData);

        foreach ($bookings as $booking) {
            $booking->update(['bill_id' => $bill->id]);
        }

        foreach ($stockItemStatuses as $itemStatus) {
            $itemStatus->save();
        }

        DB::commit();

        return $bill;
    }

    /**
     * @inheritDoc
     */
    public function closeBill(Bill $bill, array $vouchersData): Bill
    {
        return $bill;
    }

    /**
     * @inheritDoc
     */
    public function cancelOpenBill(Bill $bill, string $reason): Bill
    {
        $bill->update(['is_canceled' => true, 'reason' => $reason]);

        return $bill;
    }

    /**
     * @inheritDoc
     */
    public function cancelClosedBill(Bill $bill, array $vouchersData, string $reason): Bill
    {
        DB::beginTransaction();

        $bill->update(['is_canceled' => true, 'reason' => $reason]);

        foreach ($vouchersData as $voucher) {
            /** @var \App\Models\Journal $journal */
            $journal = $bill->journals()->create($voucher['journal']);
            $journal->entries()->createMany($voucher['entries']);
        }

        DB::commit();

        return $bill;
    }

    /**
     * @inheritDoc
     */
    public function refund(array $billData, array $voucherData, array $bookings, array $stockItemStatuses): BillRefund
    {
        DB::beginTransaction();

        /** @var \App\Models\BillRefund $billRefund */
        $billRefund = BillRefund::create($billData);

        foreach ($voucherData as $voucher) {
            /** @var \App\Models\Journal $journal */
            $journal = Journal::create($voucher['journal']);
            $journal->entries()->createMany($voucher['entries']);
        }

        $bookingIds = collect($bookings)->pluck('id');
        Booking::whereIn('id', $bookingIds)->update('payment_status', PaymentStatus::REFUNDED);

        foreach ($stockItemStatuses as $itemStatus) {
            ProductStockItemStatus::where('product_id', $itemStatus['product_id'])->increment();
        }

        DB::commit();

        return $billRefund;
    }
}
