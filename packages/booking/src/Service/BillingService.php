<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Booking;
use App\Models\Cashbook;
use App\Models\CoaLevel3;
use App\Models\Customer;
use App\Models\IncomeSource;
use App\Models\PaymentMethod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Paulina\Booking\Repository\BillRepository;
use Paulina\Booking\Transformers\ItemStatusTransformer;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Boooking\Exceptions\BillableNotFoundException;
use Paulina\Boooking\Exceptions\InvalidJournalException;
use Paulina\Boooking\Exceptions\OutOfStockException;

/**
 * Class BillingService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class BillingService
{
    private BillRepository $repository;

    public function __construct(BillRepository $repository)
    {
        $this->repository = $repository;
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
    public function createBill(int $clientId, User $user, Customer $customer, array $data): Cashbook
    {
        if (count($data['services']) === 0 && count($data['products']) === 0) {
            throw new BillableNotFoundException(trans('system.bill.no_item_found'));
        }

        /** @var \Illuminate\Database\Eloquent\Collection<Booking> $bookings */
        $bookings = $this->checkIfServicesAreBillable($clientId, $data['services']);

        /** @var \Illuminate\Database\Eloquent\Collection<ProductStockItemStatus> $products */
        $products = $this->checkIfProductsAreBillable($clientId, $data['products']);

        //TODO check if the calculations are correct.

        $cashbook = $this->prepareCashbookEntry($clientId, $user, $customer->id, $bookings, $products, $data);

        $debitEntries = $this->prepareDebitEntries($data);

        $creditEntries = $this->prepareCreditEntries($bookings, $products, $data);

        $generalJournal = $this->checkJournalEntriesHealth($debitEntries, $creditEntries);

        return $this->repository->createBill($cashbook, $generalJournal);

        //apply discounts
        //check if promotion is applicable.
    }

    private function checkIfServicesAreBillable(int $clientId, array $services): Collection|null
    {
        if (count($services) === 0) return [];

        //find valid billables
        $bookings = $this->repository->findBillableBookings($clientId, collect($services)->pluck('booking_id')->all());
        if (count($bookings) !== count($services)) {
            throw new BillableNotFoundException(trans('system.bill.invalid_services'));
        }

        return $bookings;
    }

    /**
     * Checks if the products belong to the client. It finds the product_stock_id
     * because only one stock is supported in the system as of now. Payload's
     * product_stock_id is not in use. It makes sure the product is in stock. If 
     * not then throws an OutOfStockException.
     * 
     * @param int $clientId
     * @return array
     * @throws \Paulina\Boooking\Exceptions\OutOfStockException
     */
    private function checkIfProductsAreBillable(int $clientId, array $products): Collection|null
    {
        if (count($products) === 0) return null;

        //check if products belong to client and are in stock
        $stockItemStatuses = $this->repository->findBillableProducts($clientId, collect($products)->pluck('product_id')->all());
        if (count($stockItemStatuses) !== count($products)) {
            throw new BillableNotFoundException(trans('system.bill.invalid_products'));
        }

        $quantities = collect($products)->pluck('product_id', 'quantity')->all();
        foreach ($stockItemStatuses as $status) {
            foreach ($quantities as $productId => $quantity) {
                if ($status->product_id === $productId) {
                    if ($status->quantity < $quantity) {
                        throw new OutOfStockException;
                    }
                }
            }
        }

        return $stockItemStatuses;
    }

    /**
     * 
     * @param int $clientId
     * @param \App\Models\User $user
     * @param \Illuminate\Database\Eloquent\Collection $billables
     * @param array $data
     * @return array
     */
    private function prepareCashbookEntry(
        int $clientId,
        User $user,
        int $customerId,
        Collection $bookings,
        Collection $products,
        array $data
    ): array {
        $transformedBookings = fractal()->collection($bookings)->transformWith(new BookingTransformer())->toArray();
        $transformedProducts = fractal()->collection($products)->transformWith(new ItemStatusTransformer())->toArray();
        $ccKey = Str::lower(PaymentMethod::CREDIT_CARD);
        $dcKey = Str::lower(PaymentMethod::DEBIT_CARD);
        $txType = $data[$ccKey] > 0 || $data[$dcKey] > 0 ? Cashbook::TX_BRV : Cashbook::TX_CRV;

        return [
            'tx_type' => $txType,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $user->name,
            'is_adjustment' => false,   //default value
            'bookings_serialized' => serialize($transformedBookings),
            'discount_serialized' => null,
            'promotion_serialized' => null,
            'products_serialized' => serialize($transformedProducts),
            'customer_id' => $customerId,
            'user_id' => $user->id,
            'client_id' => $clientId,

            //the following will probably be never used
            'voucher_number' => null, //auto-generated
            'cheque_number' => null,
            'bank_name' => null,
            'bank_branch' => null,
        ];
    }

    /**
     * 
     * @param array $data
     * @return array
     */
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

    /**
     * 
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array $data
     * @return array
     */
    private function prepareCreditEntries(Collection $bookings, Collection $products, array $data): array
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
        foreach ($data['services'] as $service) {
            $incomeSource = $bookings->filter(function ($booking) use ($service) {
                return $booking->service_id === $service['service_id'];
            })->first()->service->income_source_code;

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
