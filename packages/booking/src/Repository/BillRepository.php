<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository;

use App\Models\Booking;
use App\Models\BookingState;
use App\Models\Cashbook;
use App\Models\CashbookEntry;
use App\Models\PaymentStatus;
use App\Models\ProductStock;
use App\Models\ProductStockItemStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Class BillRepository
 * @package Paulina\Booking\Repository
 * @author Abdul Wadood
 */
class BillRepository implements IBillRepository
{
    /**
     * @inheritDoc
     */
    public function listBillableBookings(int $clientId, string $agendaDate, int $customerId): Collection|static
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
    public function findBillableBookings(int $clientId, int $customerId, array $bookingIds): Collection|static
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
    public function findBillableProducts(int $clientId, array $productIds): Collection|static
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
    public function createBill(array $cashbookData, array $entriesData, Collection $bookings, Collection $stockItemStatuses): Cashbook
    {
        DB::beginTransaction();
        $cashbook = Cashbook::create($cashbookData);
        $cashbook->entries()->createMany($entriesData);

        foreach ($bookings as $booking) {
            $booking->tx_date = $cashbook->tx_date;
            $booking->voucher_number = $cashbook->voucher_number;
            $booking->save();
        }

        foreach ($stockItemStatuses as $itemStatus) $itemStatus->save();

        DB::commit();

        return $cashbook;
    }
}
