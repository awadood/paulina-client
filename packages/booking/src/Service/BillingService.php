<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Booking;
use App\Models\Cashbook;
use App\Models\CoaLevel3;
use App\Models\IncomeSource;
use App\Models\PaymentMethod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Paulina\Booking\Repository\BillRepository;
use Paulina\Booking\Transformers\BillablesTransformer;
use Paulina\Boooking\Exceptions\BillableNotFoundException;
use Paulina\Boooking\Exceptions\InvalidJournalException;

/**
 * Class BillingService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class BillingService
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
     * @return \App\Models\Cashbook
     */
    public function createBill(int $clientId, User $user, array $data): Cashbook
    {
        // i need to check services and products both.
        $billableBookings = $this->checkIfBillablesAreValid($clientId, $data);

        $cashbook = $this->prepareCashbookEntry($clientId, $user, $billableBookings, $data);

        $debitEntries = $this->prepareDebitEntries($data);

        $creditEntries = $this->prepareCreditEntries($billableBookings, $data);

        $generalJournal = $this->checkJournalEntriesHealth($debitEntries, $creditEntries);

        return $this->billRepository->createBill($cashbook, $generalJournal);

        //apply discounts
        //check if promotion is applicable.
    }

    private function checkIfBillablesAreValid(int $clientId, array $data): array
    {
        $bookingIds = [];
        foreach ($data['services'] as $service) {
            $bookingIds[] = $service['booking_id'];
        }
        if (count($bookingIds) === 0) throw new BillableNotFoundException();

        //find valid billables
        $billables = $this->billRepository->checkEligiblityAndAuthorization($clientId, $bookingIds);
        if (count($billables) !== count($bookingIds)) {
            throw new BillableNotFoundException();
        }

        return fractal()->item($billables)->transformWith(new BillablesTransformer())->toArray();
    }

    private function prepareCashbookEntry(int $clientId, User $user, array $billables, array $data): array
    {
        $txType = $data[Str::lower(PaymentMethod::CREDIT_CARD)] > 0 || $data[Str::lower(PaymentMethod::DEBIT_CARD)] > 0
            ? Cashbook::TX_BRV
            : Cashbook::TX_CRV;

        return [
            'tx_type' => $txType,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $user->name,
            'is_adjustment' => false,   //default value
            'bookings_serialized' => serialize($billables),
            'discount_serialized' => null,
            'promotion_serialized' => null,
            'products_serialized' => null,
            'customer_id' => $billables[0]['customer_id'],  //All billables must have one customer only
            'user_id' => $user->id,
            'client_id' => $clientId,

            //the following will probably be never used
            'voucher_number' => null, //auto-generated
            'cheque_number' => null,
            'bank_name' => null,
            'bank_branch' => null,
        ];
    }

    private function prepareDebitEntries(array $data): array
    {
        $methodsAndAccountHeads = [
            PaymentMethod::CASH => CoaLevel3::CASH_IN_HAND,
            PaymentMethod::CREDIT_CARD => CoaLevel3::CASH_AT_BANK,
            PaymentMethod::DEBIT_CARD => CoaLevel3::CASH_AT_BANK,
        ];

        $debitEntries = [];
        foreach ($methodsAndAccountHeads as $paymentMethod => $accountHead) {
            if ($data[Str::lower($paymentMethod)] > 0) {
                $debitEntries[] = [
                    'dr_amount' => $data[Str::lower($paymentMethod)],
                    'dr_id' => $accountHead,
                    'payment_method_code' => $paymentMethod,
                ];
            }
        }

        return $debitEntries;
    }

    private function prepareCreditEntries(array $billables, $data): array
    {
        $incomeAccountHeads = [
            'service_id' => [
                IncomeSource::SALON => CoaLevel3::SALON_SERVICE,
                IncomeSource::SPA => CoaLevel3::SPA_SERVICE,
            ],
            'product_id' => [
                IncomeSource::PRODUCT => CoaLevel3::PRODUCT_SALE,
            ],
        ];

        $serviceEntries = [];
        $billablesCollection = collect($billables);
        foreach ($data['services'] as $service) {
            $incomeSource = $billablesCollection->filter(function ($billable) use ($service) {
                return $billable['service_id'] === $service['service_id'];
            })->first()['income_source_code'];

            $entry = [];
            $entry['cr_amount'] = $service['final_price'];
            $entry['cr_id'] = $incomeAccountHeads['service_id'][$incomeSource];
            $entry['service_id'] = $service['service_id'];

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

        $creditEntries = collect([])->concat($serviceEntries)->toArray();
        $creditEntries = collect($creditEntries)->concat($productEntries)->toArray();
        return $creditEntries;
    }

    /**
     * checks if the debit and credit entries meet the journal requirements.
     * 
     * @param array $debitEntries
     * @param array $creditEntries
     * @return array
     * @throws \Paulina\Boooking\Exceptions\InvalidJournalException
     */
    private function checkJournalEntriesHealth(array $debitEntries, array $creditEntries): array
    {
        $debit = $credit = 0;
        foreach ($debitEntries as $entry) {
            $debit += $entry['dr_amount'];
        }
        foreach ($creditEntries as $entry) {
            $credit += $entry['cr_amount'];
        }

        if ($debit === $credit) return collect($debitEntries)->concat($creditEntries)->toArray();

        throw new InvalidJournalException();
    }
}
