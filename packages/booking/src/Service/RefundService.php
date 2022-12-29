<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Booking;
use App\Models\Cashbook;
use App\Models\CoaLevel3;
use App\Models\IncomeSource;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Paulina\Booking\Repository\BillRepository;
use Paulina\Booking\Transformers\ItemStatusTransformer;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Exceptions\NoVoucherFoundException;
use Paulina\Booking\Exceptions\OutOfStockException;
use Paulina\Booking\Exceptions\PriceMismatchException;
use Paulina\Booking\Exceptions\VoucherMismatchException;
use Paulina\Booking\Repository\BookingRepository;

/**
 * Class RefundService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class RefundService
{
    private BillRepository $billRepository;
    private BookingRepository $bookingRepository;

    public function __construct(BillRepository $billRepository, BookingRepository $bookingRepository)
    {
        $this->billRepository = $billRepository;
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * It adds a new booking status of an booking service
     *
     * @param Booking $booking
     * @param string $statusCode
     * @param string|null $notes
     * @param int $modifier
     * @return \App\Models\Cashbook
     * @throws \Paulina\Booking\Exceptions\NoVoucherFoundException
     */
    public function refund(int $clientId, User $user, array $data): Cashbook
    {
        $cashbook = $this->billRepository->findVoucher($clientId, $data['tx_date'], $data['voucher_number']);
        if ($cashbook === null) {
            throw new NoVoucherFoundException;
        }
        $bookingsSerialized = unserialize($cashbook->bookings_serialized);
        if (collect($bookingsSerialized)->where('id', $data['booking_id'])->first() === null) {
            throw new VoucherMismatchException;
        }

        // prepare payment voucher
        $booking = $this->bookingRepository->find($data['booking_id']);
        $booking->payment_status = PaymentStatus::REFUNDED;
        $transformedBooking = fractal()->collection([$booking])->transformWith(new BookingTransformer())->toArray();

        $cashbookEntry = [
            'tx_type' => $data['payment_method'] === PaymentMethod::CASH ? Cashbook::TX_CPV : Cashbook::TX_BPV,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => $data['reason'],
            'user_name' => $user->name,
            'is_adjustment' => false,   //default value
            'bookings_serialized' => $transformedBooking,
            'discount_serialized' => null,
            'promotion_serialized' => null,
            'products_serialized' => null,
            'customer_id' => $booking->customer_id,
            'user_id' => $user->id,
            'client_id' => $clientId,
            // voucher_number, cheque_number, bank_name, bank_branch will probably be never used
        ];

        $incomeAccountHeads = [
            'booking_id' => [
                IncomeSource::SALON => CoaLevel3::SALON_SERVICE,
                IncomeSource::SPA => CoaLevel3::SPA_SERVICE,
            ],
            'product_id' => [
                IncomeSource::PRODUCT => CoaLevel3::PRODUCT_SALE,
            ],
        ];

        $serviceEntries = [];
        foreach ($data['services'] as $service) {
            $booking = $bookings->filter(function ($booking) use ($service) {
                return $booking->id === $service['booking_id'];
            })->first();

            $entry = [];
            $entry['cr_amount'] = $service['final_price'];
            $entry['cr_id'] = $incomeAccountHeads['booking_id'][$booking->service->income_source_code];
            $entry['service_id'] = $booking->service->id;

            $serviceEntries[] = $entry;
        }

        $productEntries = [];
        foreach ($data['products'] as $product) {
            $entry = [];
            $entry['cr_amount'] = $product['final_price'];
            $entry['cr_id'] = CoaLevel3::PRODUCT_SALE;
            $entry['product_id'] = $product['product_id'];

            $productEntries[] = $entry;
        }

        $debitEntries = collect([])->concat($serviceEntries)->toArray();
        $debitEntries = collect($debitEntries)->concat($productEntries)->toArray();
        return $debitEntries;







        $methodsAndAccountHeads = [
            PaymentMethod::CASH => CoaLevel3::CASH_IN_HAND,
            PaymentMethod::CREDIT_CARD => CoaLevel3::CASH_AT_BANK,
            PaymentMethod::DEBIT_CARD => CoaLevel3::CASH_AT_BANK,
        ];

        $creditEntries = [];
        foreach ($methodsAndAccountHeads as $paymentMethod => $accountHead) {
            if ($paymentVia[Str::lower($paymentMethod)] > 0) {
                $creditEntries[] = [
                    'dr_amount' => $paymentVia[Str::lower($paymentMethod)],
                    'dr_id' => $accountHead,
                    'payment_method_code' => $paymentMethod,
                ];
            }
        }

        if ($discount) {
            $creditEntries[] = [
                'dr_amount' => $discount['amount'],
                'dr_id' => CoaLevel3::DISCOUNT,
                'discount_id' => $discount['id']
            ];
        }

        if ($promotion) {
            $creditEntries[] = [
                'dr_amount' => $promotion['amount'],
                'dr_id' => CoaLevel3::PROMOTION,
                'promotion_id' => $promotion['id']
            ];
        }

        return $creditEntries;

        if ($cashbook->promotion_serialized || $cashbook->discount_serialized) {
            throw new \Exception('will implement it.');
        }

        throw new \Exception;

        // bookings_serialized',
        // 'discount_serialized',
        // 'promotion_serialized',
        // 'products_serialized'
    }
}
