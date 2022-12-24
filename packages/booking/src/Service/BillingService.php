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
use Paulina\Booking\Exceptions\OutOfStockException;
use Paulina\Booking\Exceptions\PriceMismatchException;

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
    public function createBill(int $clientId, User $user, array $data): Cashbook
    {
        if (count($data['services']) === 0 && count($data['products']) === 0) {
            throw new BillableNotFoundException(trans('system.bill.no_item_found'));
        }

        /** @var \Illuminate\Database\Eloquent\Collection<Booking> $bookings */
        $bookings = $this->checkIfServicesAreBillable($clientId, $data['customer_id'], $data['services']);

        /** @var \Illuminate\Database\Eloquent\Collection<ProductStockItemStatus> $stockItemStatuses */
        $stockItemStatuses = $this->checkIfProductsAreBillable($clientId, $data['products']);

        $this->checkIfPriceCalculationIsCorrect($stockItemStatuses, $data['products']);

        $cashbook = $this->prepareCashbookEntry($clientId, $user, $bookings, $stockItemStatuses, $data);

        $debitEntries = $this->prepareDebitEntries($data['payment'], $data['discount'], $data['promotion']);

        $creditEntries = $this->prepareCreditEntries($bookings, $stockItemStatuses, $data);

        $generalJournal = $this->checkJournalEntriesHealth($debitEntries, $creditEntries);

        $this->updateBookingPaymentStatus($bookings, $data['payment']);

        $this->updateStockItemStatus($stockItemStatuses, $data['products']);

        return $this->repository->createBill($cashbook, $generalJournal, $bookings, $stockItemStatuses);

        //apply discounts
        //check if promotion is applicable.
    }

    /**
     * Checks if the services belong to the client. It ensures the services are
     * are billable. A service is a billable if the payment status is unpaid.
     * If the number of <var>$services</var> is not equal to that of found in
     * database, then, BillableNotFoundException is thrown.
     * 
     * @param int $clientId
     * @param int $customerId
     * @return array
     * @throws \Paulina\Boooking\Exceptions\BillableNotFoundException
     */
    private function checkIfServicesAreBillable(int $clientId, int $customerId, array $services): Collection
    {
        if (count($services) === 0) return new Collection([]);

        //find valid billables
        $bookings = $this->repository->findBillableBookings($clientId, $customerId, collect($services)->pluck('booking_id')->all());
        if ($bookings->count() !== count($services)) {
            throw new BillableNotFoundException(trans('system.bill.invalid_services'));
        }

        return $bookings;
    }

    /**
     * Checks if the products belong to the client. It makes sure the product 
     * is in stock. If not then throws an OutOfStockException.
     * 
     * @param int $clientId
     * @return array
     * @throws \Paulina\Boooking\Exceptions\OutOfStockException
     */
    private function checkIfProductsAreBillable(int $clientId, array $products): Collection
    {
        if (count($products) === 0) return new Collection([]);

        //check if products belong to client and are in stock
        $stockItemStatuses = $this->repository->findBillableProducts($clientId, collect($products)->pluck('product_id')->all());
        if ($stockItemStatuses->count() !== count($products)) {
            throw new BillableNotFoundException(trans('system.bill.invalid_products'));
        }

        $quantities = collect($products)->pluck('product_id', 'quantity')->all();
        foreach ($stockItemStatuses as $status) {
            foreach ($quantities as $productId => $quantity) {
                if ($status->product_id === $productId) {
                    if ($status->quantity < $quantity) {
                        throw new OutOfStockException(trans('system.product.out_of_stock'));
                    }
                }
            }
        }

        return $stockItemStatuses;
    }

    /**
     * The price calculation for products only is verified because A user has
     * support to change the service price, therefore, there is no need to
     * validate price calculation for bookings.
     * @param \Illuminate\Database\Eloquent\Collection $stockItemStatuses
     * @param array $products
     * @throws \Paulina\Boooking\Exceptions\PriceMismatchException
     */
    private function checkIfPriceCalculationIsCorrect(Collection $stockItemStatuses, array $products)
    {
        foreach ($stockItemStatuses as $stockItem) {
            $product = Arr::first($products, function ($value, $key) use ($stockItem) {
                return $value['product_id'] === $stockItem->product_id;
            });

            $validPrice = $product['quantity'] * $stockItem->retail_price;
            if (round($validPrice, 2) !== round($product['final_price'], 2)) {
                throw new PriceMismatchException(trans('system.bill.price_mismatch'));
            }
        }
    }

    /**
     * 
     * @param int $clientId
     * @param \App\Models\User $user
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $stockItemStatuses
     * @param array $data
     * @return array
     */
    private function prepareCashbookEntry(
        int $clientId,
        User $user,
        Collection $bookings,
        Collection $stockItemStatuses,
        array $data
    ): array {
        $transformedBookings = fractal()->collection($bookings)->transformWith(new BookingTransformer())->toArray();
        $transformedProducts = fractal()->collection($stockItemStatuses)->transformWith(new ItemStatusTransformer())->toArray();
        $cKey = Str::lower(PaymentMethod::CASH);
        $ccKey = Str::lower(PaymentMethod::CREDIT_CARD);
        $dcKey = Str::lower(PaymentMethod::DEBIT_CARD);
        $txType = null;
        if ($data['payment'][$cKey] > 0 && !$data['payment'][$ccKey] && !$data['payment'][$dcKey]) {
            $txType = PaymentMethod::CASH;
        }
        if ($data['payment'][$ccKey] > 0 && !$data['payment'][$cKey] && !$data['payment'][$dcKey]) {
            $txType = PaymentMethod::CREDIT_CARD;
        }
        if ($data['payment'][$dcKey] > 0 && !$data['payment'][$ccKey] && !$data['payment'][$cKey]) {
            $txType = PaymentMethod::DEBIT_CARD;
        }

        return [
            'tx_type' => $txType,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $user->name,
            'is_adjustment' => false,   //default value
            'bookings_serialized' => serialize($bookings->count() > 0 ? $transformedBookings : null),
            'discount_serialized' => null,
            'promotion_serialized' => null,
            'products_serialized' => serialize($stockItemStatuses->count() > 0 ? $transformedProducts : null),
            'customer_id' => $data['customer_id'],
            'user_id' => $user->id,
            'client_id' => $clientId,
            // voucher_number, cheque_number, bank_name, bank_branch will probably be never used
        ];
    }

    /**
     * 
     * @param array $data
     * @param array|null $discount
     * @param array|null $promotion
     * @return array
     */
    private function prepareDebitEntries(array $paymentVia, ?array $discount, ?array $promotion): array
    {
        $methodsAndAccountHeads = [
            PaymentMethod::CASH => CoaLevel3::CASH_IN_HAND,
            PaymentMethod::CREDIT_CARD => CoaLevel3::CASH_AT_BANK,
            PaymentMethod::DEBIT_CARD => CoaLevel3::CASH_AT_BANK,
        ];

        $debitEntries = [];
        foreach ($methodsAndAccountHeads as $paymentMethod => $accountHead) {
            if ($paymentVia[Str::lower($paymentMethod)] > 0) {
                $debitEntries[] = [
                    'dr_amount' => $paymentVia[Str::lower($paymentMethod)],
                    'dr_id' => $accountHead,
                    'payment_method_code' => $paymentMethod,
                ];
            }
        }

        if ($discount) {
            $debitEntries[] = [
                'dr_amount' => $discount['amount'],
                'dr_id' => CoaLevel3::DISCOUNT,
                'discount_id' => $discount['id']
            ];
        }

        if ($promotion) {
            $debitEntries[] = [
                'dr_amount' => $promotion['amount'],
                'dr_id' => CoaLevel3::PROMOTION,
                'promotion_id' => $promotion['id']
            ];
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
        $debit = round($debit, 2);

        foreach ($creditEntries as $entry) {
            $credit += $entry['cr_amount'];
        }
        $credit = round($credit, 2);

        if ($debit === $credit) return collect($debitEntries)->concat($creditEntries)->toArray();

        throw new InvalidJournalException(trans('system.bill.invalid_journal', ['debit' => $debit, 'credit' => $credit]));
    }

    /**
     * updates the payment status of each booking.
     * 
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param array $paymentSummary
     */
    private function updateBookingPaymentStatus(Collection $bookings, array $paymentSummary)
    {
        if ($bookings->count() === 0) return;

        $status = null;
        if ($paymentSummary[Str::lower(PaymentMethod::CASH)] > 0) {
            $status = PaymentStatus::PAID_CASH;
        }
        if ($paymentSummary[Str::lower(PaymentMethod::CREDIT_CARD)] > 0) {
            $status = $status === PaymentStatus::PAID_CASH ? PaymentStatus::PAID_MIXED : PaymentStatus::PAID_CREDIT_CARD;
        }
        if ($paymentSummary[Str::lower(PaymentMethod::DEBIT_CARD)] > 0) {
            $status = $status !== null ? PaymentStatus::PAID_MIXED : PaymentStatus::PAID_DEBIT_CARD;
        }

        foreach ($bookings as $booking) {
            $booking->payment_status = $status;
        }
    }

    /**
     * decreases the available quanitity of the stock item by the quantity sold
     * and updates low_stock and in_stock status
     * 
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param array $paymentSummary
     */
    private function updateStockItemStatus(Collection $stockItemStatuses, array $soldProducts)
    {
        foreach ($stockItemStatuses as $itemStatus) {
            foreach ($soldProducts as $product) {
                if ($itemStatus->product_id === $product['product_id']) {
                    $itemStatus->quantity -= $product['quantity'];
                    $itemStatus->low_stock = $itemStatus->quantity <= $itemStatus->notify_stock_quantity;
                    $itemStatus->in_stock = $itemStatus->quantity > 0;
                }
            }
        }
    }
}
