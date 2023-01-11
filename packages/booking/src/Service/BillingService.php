<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Booking;
use App\Models\Cashbook;
use App\Models\CoaLevel3;
use App\Models\CoreConfig;
use App\Models\IncomeSource;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Models\User;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Paulina\Booking\Transformers\ItemStatusTransformer;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Exceptions\OutOfStockException;
use Paulina\Booking\Exceptions\PriceMismatchException;
use Paulina\Booking\Exceptions\UndefinedTransactionTypeException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Class BillingService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class BillingService
{
    private const VOUCHER_RECEIPT = 'CRV_OR_BRV';
    private const VOUCHER_JV = 'JV';

    private IBillRepository $repository;
    private ICoreConfigDataRepository $coreConfigRepository;

    private array $coreConfig;

    // TODO I should consider loading all needed data from db first. if need throw authorized exception.

    public function __construct(IBillRepository $repository, ICoreConfigDataRepository $coreConfigRepository)
    {
        $this->repository = $repository;
        $this->coreConfigRepository = $coreConfigRepository;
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

        $this->coreConfig = $this->coreConfigRepository->getCoreConfigData($clientId);

        /** @var \Illuminate\Database\Eloquent\Collection<Booking> $bookings */
        $bookings = $this->checkIfServicesAreBillable($clientId, $data['customer_id'], $data['services']);
        $this->updateBookingPaymentInfo($bookings, $data['services'], $data['payment']);

        /** @var \Illuminate\Database\Eloquent\Collection<ProductStockItemStatus> $stockItemStatuses */
        $stockItemStatuses = $this->checkIfProductsAreBillable($clientId, $data['products']);
        $this->updateStockItemStatus($stockItemStatuses, $data['products']);

        $this->checkIfPriceCalculationIsCorrect($stockItemStatuses, $data['products']);
        $this->checkIfTaxCalculationIsCorrect($stockItemStatuses, $data['products']);

        $bill = $this->prepareBill($clientId, $user, $bookings, $stockItemStatuses, $data);

        $vouchers = [];
        switch ($this->determineVoucherType($data['payment'])) {
            case static::VOUCHER_RECEIPT:
                $vouchers[] = $this->prepareReceiptVoucher($clientId, $user, $bookings, $stockItemStatuses, $data);
                break;
            case static::VOUCHER_JV:
                $vouchers = $this->prepareJvVouchers($clientId, $user, $bookings, $stockItemStatuses, $data);
                break;
            default:
                throw new UndefinedTransactionTypeException;
        }

        $this->verifyGeneralJournalHealth($vouchers);

        return $this->repository->createBill([], [], $bookings, $stockItemStatuses);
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
     * Validates if the tax is calculated correctly.
     *
     * @param \Illuminate\Database\Eloquent\Collection $stockItemStatuses
     * @param array $products
     * @throws \Paulina\Boooking\Exceptions\PriceMismatchException
     */
    private function checkIfTaxCalculationIsCorrect(Collection $stockItemStatuses, array $products)
    {
    }

    /**
     * updates the payment status of each booking.
     * 
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param array $paymentSummary
     */
    private function updateBookingPaymentInfo(Collection $bookings, array $services, array $paymentSummary)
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
            foreach ($services as $service) {
                if ($service['booking_id'] === $booking->id) {
                    $booking->final_price = $service['final_price'];
                }
            }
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

    /**
     * 
     * @param int $clientId
     * @param \App\Models\User $user
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array $data
     * @return array
     */
    private function prepareBill(int $clientId, User $user, Collection $bookings, Collection $products, array $data): array
    {
        $transformedBookings = fractal()->collection($bookings)->transformWith(new BookingTransformer());
        $transformedProducts = fractal()->collection($products)->transformWith(new ItemStatusTransformer());
        return [
            'billing_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'subtotal' => $data['summary']['subtotal'],
            'discount' => $data['summary']['discount'],
            'promotion' => $data['summary']['promotion'],
            'tax' => $data['summary']['tax'],
            'previous_balance' => $data['summary']['pending'],
            'total' => $data['summary']['total'],
            'cash' => $data['payment']['cash'],
            'credit_card' => $data['payment']['credit_card'],
            'debit_card' => $data['payment']['debit_card'],
            'balance' => $data['payment']['balance'],
            'adjust_balance' => $data['payment']['adjust_balance'],
            'notes' => $data['notes'],
            'user_name' => $user->name,
            'bookings_serialized' => $bookings->count() > 0 ? serialize($transformedBookings->toArray()) : null,
            'discount_serialized' => null,
            'promotion_serialized' => null,
            'products_serialized' => $products->count() > 0 ? serialize($transformedProducts->toArray()) : null,
            'taxes_serialized' => null,
            'package_serialized' => null,
            'package_id' => null,
            'customer_id' => $data['customer_id'],
            'user_id' => $user->id,
            'client_id' => $clientId,
        ];
    }

    /**
     * determines the voucher type. A voucher type is a <code>VOUCHER_JV</code>
     * if the balance needs to be adjusted or the payment is made with multiple
     * methods.
     *
     * If payment is made through either cash or credit card or debit card then
     * the voucher type is <code>VOUCHER_RECEIPT</code>.
     *
     * @param array $payment
     * @return string either <code>VOUCHER_JV</code> or <code>VOUCHER_RECEIPT</code>
     */
    private function determineVoucherType(array $payment): string
    {
        $paymentMethods = [];
        if ($payment[Str::lower(PaymentMethod::CASH)] > 0) {
            $paymentMethods[] = PaymentMethod::CASH;
        }
        if ($payment[Str::lower(PaymentMethod::CREDIT_CARD)] > 0) {
            $paymentMethods[] = PaymentMethod::CREDIT_CARD;
        }
        if ($payment[Str::lower(PaymentMethod::DEBIT_CARD)] > 0) {
            $paymentMethods[] = PaymentMethod::DEBIT_CARD;
        }

        return $payment['adjust_balance'] || count($paymentMethods) > 1 ? static::VOUCHER_JV : static::VOUCHER_RECEIPT;
    }

    /**
     * Checks if the services belong to the client. It ensures the services are
     *
     * @param int $clientId
     * @param \App\Models\User $user
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array $data
     * @return array
     * @throws \Paulina\Boooking\Exceptions\BillableNotFoundException
     */
    private function prepareReceiptVoucher(int $clientId, User $user, Collection $bookings, Collection $products, array $data): array
    {
        $txType = $data['payment']['cash'] > 0 ? Cashbook::TX_CRV : Cashbook::TX_BRV;
        $cashbook = $this->prepareCashbook($clientId, $user, $txType, $data);

        $entries1 = $this->debitCashBalance($data['payment']);
        $entries2 = $this->debitBankBalances($data['payment']);
        $entries3 = $this->debitExpenditures($data);
        $entries4 = $this->creditIncomeAndLiabilities($bookings, $products, $data);

        $entries = collect($entries1)->concat($entries2)->concat($entries3)->concat($entries4);
        return [['cashbook' => $cashbook, 'entries' => $entries->toArray()]];
    }

    /**
     * Checks if the services belong to the client. It ensures the services are
     *
     * @param int $clientId
     * @param \App\Models\User $user
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array $data
     * @return array
     * @throws
     */
    private function prepareJvVouchers(int $clientId, User $user, Collection $bookings, Collection $products, array $data): array
    {
        $vouchers = [];

        //prepare cashbook, journel entries, and add to vouchers
        $cashbook = $this->prepareCashbook($clientId, $user, Cashbook::TX_JV, $data);
        $entries1 = $this->debitReceivable($data['summary']['total']);
        $entries2 = $this->debitExpenditures($data);
        $entries3 = $this->creditIncomeAndLiabilities($bookings, $products, $data);
        $entries = collect($entries1)->concat($entries2)->concat($entries3);
        $vouchers[] = ['cashbook' => $cashbook, 'entries' => $entries->toArray()];

        //prepare cashbook, journel entries, and add to vouchers
        if ($data['payment']['cash'] > 0) {
            $cashbook = $this->prepareCashbook($clientId, $user, Cashbook::TX_CRV, $data);
            $entries1 = $this->debitCashBalance($data['payment']['cash']);
            $entries2 = $this->creditReceivable($data['payment']['cash']);
            $entries = collect($entries1)->concat($entries2);
            $vouchers[] = ['cashbook' => $cashbook, 'entries' => $entries->toArray()];
        }

        //prepare cashbook, journel entries, and add to vouchers
        if ($data['payment']['credit_card'] > 0 || $data['payment']['debit_card'] > 0) {
            $cashbook = $this->prepareCashbook($clientId, $user, Cashbook::TX_BRV, $data);
            $entries1 = $this->debitBankBalances($data['payment']);
            $entries2 = $this->creditReceivable(collect($entries)->sum('debit'));
            $entries = collect($entries1)->concat($entries2);
            $vouchers[] = ['cashbook' => $cashbook, 'entries' => $entries->toArray()];
        }

        return $vouchers;
    }

    /**
     * 
     * @param int $clientId
     * @param \App\Models\User $user
     * @param array $data
     * @return array
     */
    private function prepareCashbook(int $clientId, User $user, string $txType, array $data): array
    {
        return [
            'tx_type' => $txType,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $user->name,
            'is_adjustment' => false,   //default value
            'customer_id' => $data['customer_id'],
            'user_id' => $user->id,
            'client_id' => $clientId,
        ];
    }

    private function debitCashBalance(float $amount): array
    {
        return [['debit' => $amount, 'dr_id' => CoaLevel3::CASH_IN_HAND]];
    }

    private function debitBankBalances(array $payment): array
    {
        $entries = [];
        if ($payment['credit_card'] > 0) {
            $expense = round($payment['credit_card'] * $this->coreConfig[CoreConfig::SPAN_RATE_CC] / 100, 2);
            $debit = round($payment['credit_card'] - $expense, 2);
            $entries[] = ['debit' => $debit, 'dr_id' => CoaLevel3::CREDIT_CARD];
            if ($expense) {
                $entries[] = ['debit' => $debit, 'dr_id' => CoaLevel3::BANK_CHARGES_CREDIT_CARD];
            }
        }

        if ($payment['debit_card'] > 0) {
            $expense = round($payment['debit_card'] * $this->coreConfig[CoreConfig::SPAN_RATE_DC] / 100, 2);
            $debit = round($payment['debit_card'] - $expense, 2);
            $entries[] = ['debit' => $debit, 'dr_id' => CoaLevel3::DEBIT_CARD];
            if ($expense) {
                $entries[] = ['debit' => $debit, 'dr_id' => CoaLevel3::BANK_CHARGES_DEBIT_CARD];
            }
        }

        return $entries;
    }

    private function debitExpenditures(array $data): array
    {
        $entries = [];
        if (Arr::exists($data, 'discount')) {
            $discount = $data['discount'];
            $entries[] = ['debit' => $discount['amount'], 'dr_id' => CoaLevel3::DISCOUNT, 'discount_id' => $discount['id']];
        }

        if (Arr::exists($data, 'promotion')) {
            $promotion = $data['promotion'];
            $entries[] = ['debit' => $promotion['amount'], 'dr_id' => CoaLevel3::PROMOTION, 'promotion_id' => $promotion['id']];
        }

        // if (Arr::exists($data, 'package')) {
        //     $package = $data['package'];
        //     $entries[] = ['debit' => $package['amount'], 'dr_id' => CoaLevel3::package, 'package_id' => $package['id']];
        // }

        return $entries;
    }

    private function debitReceivable(float $amount): array
    {
        return [['debit' => $amount, 'dr_id' => CoaLevel3::CONSIDER_GOOD]];
    }

    private function creditIncomeAndLiabilities(Collection $bookings, Collection $products, array $data): array
    {
        $salonOrSpaHeads = [
            IncomeSource::SALON => CoaLevel3::SALON_SERVICE,
            IncomeSource::SPA => CoaLevel3::SPA_SERVICE,
        ];

        $serviceEntries = [];
        foreach ($data['services'] as $service) {
            $booking = $bookings->filter(function ($booking) use ($service) {
                return $booking->id === $service['booking_id'];
            })->first();

            $entry = [];
            $entry['credit'] = $service['final_price'];
            $entry['cr_id'] = $salonOrSpaHeads[$booking->service->income_source_code];
            $entry['service_id'] = $booking->service_id;

            $serviceEntries[] = $entry;
        }

        $productEntries = [];
        foreach ($data['products'] as $product) {
            $stockStatus = $products->filter(function ($status) use ($product) {
                return $status->product_id === $product['product_id'];
            })->first();

            $entry = [];
            $entry['credit'] = $stockStatus->retail_price;
            $entry['cr_id'] = CoaLevel3::PRODUCT_SALE;
            $entry['product_id'] = $stockStatus->product_id;

            $productEntries[] = $entry;
        }

        // GST & VAT & Other Taxes

        return collect($serviceEntries)->concat($productEntries)->toArray();
    }

    private function creditReceivable(float $amount): array
    {
        return [['credit' => $amount, 'cr_id' => CoaLevel3::CONSIDER_GOOD]];
    }

    private function addArrears(): array
    {
        return [];
    }

    /**
     * ensures the debit amount equals credit amount for each voucher
     *
     * @param array $vouchers
     * @throws \Paulina\Boooking\Exceptions\InvalidJournalException
     */
    private function verifyGeneralJournalHealth(array $vouchers)
    {
        foreach ($vouchers as $voucher) {
            $credit = collect($voucher['entries'])->sum('credit');
            $debit = collect($voucher['entries'])->sum('debit');

            if ($credit !== $debit) {
                $message = trans('system.bill.invalid_journal', ['debit' => $debit, 'credit' => $credit]);
                throw new InvalidJournalException($message);
            }
        }
    }
}
