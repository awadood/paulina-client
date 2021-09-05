<?php
declare(strict_types=1);

namespace Paulina\Appointment\Repository;

use App\Models\Cashbook;
use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\AppointmentServiceStatus;
use App\Models\CashbookEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Paulina\Appointment\Repository\Contracts\IBillRepository;

/**
 * Class BillRepository
 * @package Paulina\Appointment\Repository
 * @author Abdul Wadood
 */
class BillRepository implements IBillRepository
{
    /**
     * @inheritDoc
     */
    public function createBill(int $clientId, User $user, Appointment $appointment, array $data): void
    {
        DB::beginTransaction();
        $lastVoucher = Cashbook::where('client_id', $clientId)
            ->where('tx_date', $appointment->appointment_date)
            ->where('voucher_number', 'like', 'CRV%')
            ->count();
        $voucherNumber = implode('-', [
            'CRV',
            Str::upper(Carbon::parse($appointment->appointment_date)->format('Y-M-d')),
            Str::padLeft($lastVoucher + 1, 3, '0'),
        ]);
        Cashbook::create([
            'voucher_number' => $voucherNumber,
            'narration' => trans('system.bill.narration'),
            'tx_date' => $appointment->appointment_date,
            'tx_year_month' => (int) Carbon::parse($appointment->appointment_date)->format('Y-m'),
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
        $appointment->update([]);
        $appointment->services()->update([]);

        DB::commit();

        return ;//$appointment;
    }
}
