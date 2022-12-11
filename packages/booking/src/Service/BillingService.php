<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;
use Paulina\Booking\Repository\BillRepository;
use Paulina\Booking\Repository\BookingRepository;

/**
 * Class AgendaService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class AgendaService
{
    private BillRepository $billRepository;

    public function __construct(BillRepository $billRepository)
    {
        $this->billRepository = $billRepository;
    }

    /**
     * It adds a new booking status of an booking service
     *
     * @param Booking $booking
     * @param string $statusCode
     * @param string|null $notes
     * @param int $modifier
     */
    public function prepareBill(int $clientId, User $user, array $data): void
    {
        //extract billable booking IDs
        $bookings = [];
        foreach ($data['items'] as $item) {
            $bookings[] = $item['booking_id'];
        }
        if (Arr::count($bookings) === 0) return;

        //check if illegal activity
        $clientId = (int) session('client_id');
        $billables = $this->billRepository->checkEligiblityAndAuthorization($clientId, $bookings);
        if (Arr::count($billables) !== Arr::count($bookings) || Arr::count($bookings) == 0) {
            throw new AuthorizationException();
        }

        //apply discounts
        //check if promotion is applicable.

        //prepare journal entries
        $paymentVia = PaymentMethod::CASH;
        if ($data['cc'] > 0) $paymentVia = PaymentMethod::CREDIT_CARD;
        if ($data['dc'] > 0) $paymentVia = PaymentMethod::DEBIT_CARD;
        $cashbook = [
            'narration' => trans('system.bill.narration'),
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'user_name' => $user->name,
            'payment_method_code' => $paymentVia,
            'user_id' => $user->id,
            'client_id' => $clientId,

            //probably will never be used
            'voucher_number' => null, //auto-generated
            'cheque_number' => null,
            'bank_name' => null,
            'bank_branch' => null,

            'tx_type' => null,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $user->name,
            'is_adjustment' => false,   //default value
            'bookings_serialized' => serialize($billables),
            'discount_serialized' => null,
            'promotion_serialized' => null,
            'products_serialized' => null,
            'customer_id' => null,
            'user_id' => $user->id,
            'client_id' => $clientId,
        ];

        foreach ($data['items'] as $item) {
            $bookings[] = $item['booking_id'];
        }

        $journal = [
            [
                'dr_amount' => null,
                'dr_id' => null,
                'cashbook_id' => null, //remove it. repo should insert it when needed
                'payment_method_code' => $paymentVia,
                'service_id' => null,
                'product_id' => null,
                'employee_id' => null,
                'discount_id' => null,
                'promotion_id' => null,
            ],
            [
                'cr_amount' => null,
                'cr_id' => null,
                'cashbook_id' => null, //remove it. repo should insert it when needed
                'service_id' => null,
                'product_id' => null,
                'employee_id' => null,
                'discount_id' => null,
                'promotion_id' => null,
            ],
        ];
    }
}
