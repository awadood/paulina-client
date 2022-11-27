<?php

declare(strict_types=1);

namespace Paulina\Booking\Repository;

use App\Models\Booking;
use App\Models\BookingState;
use App\Models\Cashbook;
use App\Models\CashbookEntry;
use App\Models\PaymentStatus;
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
        return Booking::with('service')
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
    public function createBill(int $clientId, User $user, Booking $booking, array $data): void
    {
        DB::beginTransaction();
        $lastVoucher = Cashbook::where('client_id', $clientId)
            ->where('tx_date', $booking->booking_date)
            ->where('voucher_number', 'like', 'CRV%')
            ->count();
        $voucherNumber = implode('-', [
            'CRV',
            Str::upper(Carbon::parse($booking->booking_date)->format('Y-M-d')), //y-m-d
            Str::padLeft($lastVoucher + 1, 3, '0'),
        ]);
        Cashbook::create([
            'voucher_number' => $voucherNumber,
            'narration' => trans('system.bill.narration'),
            'tx_date' => $booking->booking_date,
            'tx_year_month' => (int) Carbon::parse($booking->booking_date)->format('Y-m'),
            'cheque_number' => null,
            'bank_name' => null,
            'bank_branch' => null,
            'user_name' => $user->name,
            'is_adjustment' => false,
            'payment_option_code',
            'user_id' => $user->id,
            'client_id' => $clientId,
        ]);
        CashbookEntry::create([]);
        CashbookEntry::create([]);
        $booking->update([]);
        $booking->services()->update([]);

        DB::commit();

        return; //$booking;
    }
}
