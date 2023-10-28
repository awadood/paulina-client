<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Cashbook;
use App\Models\CoaLevel3;
use App\Models\CoreConfig;
use App\Models\Discount;
use App\Models\IncomeSource;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Models\ProductStockItemStatus;
use App\Models\Promotion;
use App\Models\User;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Str;
use Paulina\Booking\Transformers\ItemStatusTransformer;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Exceptions\UndefinedTransactionTypeException;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Booking\Service\Verifiers\BookingVerifier;
use Paulina\Booking\Service\Verifiers\DiscountVerifier;
use Paulina\Booking\Service\Verifiers\ProductVerifier;
use Paulina\Booking\Service\Verifiers\PromotionVerifier;
use Paulina\Booking\Service\Verifiers\TaxVerifier;
use Paulina\Discount\Transformers\DiscountTransformer;
use Paulina\Promotion\Transformers\PromotionTransformer;

/**
 * BillingService assists preparing the data for inserting into database. It
 * applies validation checks over the calculation and ensures the legal access
 * of models.
 *
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class BillingService
{
    private const VOUCHER_RECEIPT_ONLY = 'CRV_OR_BRV';
    private const VOUCHER_JV_ONLY = 'JV';
    private const VOUCHER_JV_WITH_ARREAR = 'JV_WITH_ARREAR';

    private IBillRepository $repository;
    private ICoreConfigDataRepository $coreConfigRepository;

    private BookingVerifier $bookingVerifier;
    private DiscountVerifier $discountVerifier;
    private ProductVerifier $productVerifier;
    private PromotionVerifier $promotionVerifier;
    private TaxVerifier $taxVerifier;

    private User $authUser;
    private array $coreConfig;

    public function __construct(
        IBillRepository $repository,
        ICoreConfigDataRepository $coreConfigRepository,
        BookingVerifier $bookingVerifier,
        DiscountVerifier $discountVerifier,
        ProductVerifier $productVerifier,
        PromotionVerifier $promotionVerifier,
        TaxVerifier $taxVerifier
    ) {
        $this->repository = $repository;
        $this->coreConfigRepository = $coreConfigRepository;
        $this->bookingVerifier = $bookingVerifier;
        $this->discountVerifier = $discountVerifier;
        $this->productVerifier = $productVerifier;
        $this->promotionVerifier = $promotionVerifier;
        $this->taxVerifier = $taxVerifier;
    }

    /**
     * It creates a bill for the sold services and/or products. The process
     * involves inserting records into the tables: bills, cashbooks,
     * cashbook_entries, customer_arrears, and updates payment information
     * of the bookings, and product_stock_item_statuses.
     *
     * @param int $clientId
     * @param \App\Models\User $user
     * @param array $data
     * @return \App\Models\Bill
     */
    public function createBill(int $clientId, User $user, array $data): Bill
    {
        if (count($data['services']) === 0 && count($data['products']) === 0) {
            throw new BillableNotFoundException(trans('system.bill.no_item_found'));
        }

        $this->authUser = $user;
        $this->coreConfig = $this->coreConfigRepository->getCoreConfigData($clientId);

        /** @var \Illuminate\Database\Eloquent\Collection<Booking> $bookings */
        $bookings = $this->bookingVerifier->verify($clientId, $data['customer_id'], $data['services']);

        /** @var \Illuminate\Database\Eloquent\Collection<ProductStockItemStatus> $products */
        $products = $this->productVerifier->verify($clientId, $data['products']);

        /** @var \App\Models\Discount $discount */
        $discount = $this->discountVerifier->verify($clientId, $data['subtotal'], $data['discount']);

        /** @var \Illuminate\Database\Eloquent\Collection<Promotion> $promotions */
        $promotions = $this->promotionVerifier->verify($clientId, $bookings, $products, $data);

        /** @var array $taxes contains keys named as gst, vat, other, models */
        $taxes = $this->taxVerifier->verify($clientId, $this->coreConfig, $data);

        $this->updateBookingPaymentInfo($bookings, $data['services'], $data['payment']);
        $this->updateStockItemStatus($products, $data['products']);

        $bill = $this->prepareBill($clientId, $bookings, $products, $discount, $promotions, $taxes, $data);

        $voucherCategory = $this->determineVoucherCategory($data['total'], $data['payment']);
        $vouchers = [];
        switch ($voucherCategory) {
            case static::VOUCHER_RECEIPT_ONLY:
                $vouchers[] = $this->prepareReceiptVoucher($clientId, $bookings, $products, $taxes, $data);
                break;
            case static::VOUCHER_JV_ONLY:
            case static::VOUCHER_JV_WITH_ARREAR:
                $vouchers = $this->prepareJvVouchers($clientId, $voucherCategory, $bookings, $products, $taxes, $data);
                break;
            default:
                throw new UndefinedTransactionTypeException;
        }

        $this->checkGeneralJournalHealth($vouchers);

        return $this->repository->createBill($bill, $vouchers, $bookings, $products);
    }

    /**
     * updates the payment status and final price of each booking.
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
            /** @var \App\Models\ProductStockItemStatus $itemStatus */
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
     * prepares the data ready to be inserted into bills table.
     *
     * @param int $clientId
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param \App\Models\Discount|null $discount
     * @param \App\Models\Promotion|null $promotion
     * @param array $taxes
     * @param array $data
     * @return array
     */
    private function prepareBill(
        int $clientId,
        Collection $bookings,
        Collection $products,
        ?Discount $discount,
        ?SupportCollection $promotions,
        ?array $taxes,
        array $data
    ): array {
        $transformedBookings = fractal($bookings, new BookingTransformer)->toArray();
        $transformedProducts = fractal($products, new ItemStatusTransformer)->toArray();
        $transformedDiscount = fractal($discount, new DiscountTransformer)->toArray();
        $transformedPromotions = fractal($promotions, new PromotionTransformer)->toArray();

        //add quantity sold and final price into transformed products
        foreach ($transformedProducts as $key => $product) {
            foreach ($data['products'] as $soldProduct) {
                if ($product['product_id'] == $soldProduct['product_id']) {
                    $transformedProducts[$key]['final_price'] = $soldProduct['final_price'];
                    $transformedProducts[$key]['quantity_sold'] = $soldProduct['quantity'];
                }
            }
        }

        return [
            'billing_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'subtotal' => $data['subtotal'],
            'discount' => $data['discount'] ? $data['discount']['amount'] : 0,
            'promotion' => $data['promotion'] ? $data['promotion']['amount'] : 0,
            'tax' => $data['tax'] ?? 0,
            'previous_balance' => $data['pending'],
            'total' => $data['total'],
            'cash' => $data['payment']['cash'],
            'credit_card' => $data['payment']['credit_card'],
            'debit_card' => $data['payment']['debit_card'],
            'balance' => $data['payment']['balance'],
            'adjust_balance' => $data['payment']['adjust_balance'],
            'is_canceled' => false,
            'notes' => $data['notes'],
            'user_name' => $this->authUser->name,
            'bookings_serialized' => $bookings->count() > 0 ? serialize($transformedBookings) : null,
            'products_serialized' => $products->count() > 0 ? serialize($transformedProducts) : null,
            'taxes_serialized' => $taxes ? serialize($taxes) : null,
            'discount_serialized' => $discount ? serialize($transformedDiscount) : null,
            'promotion_serialized' => $promotions ? serialize($transformedPromotions) : null,
            'package_serialized' => null,
            'package_id' => null,
            'customer_id' => $data['customer_id'],
            'user_id' => $this->authUser->id,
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
    private function determineVoucherCategory(float $total, array $payment): string
    {
        $receivedAmount = $payment['cash'] + $payment['credit_card'] + $payment['debit_card'];
        if ($total !== round($receivedAmount, 2)) {
            return static::VOUCHER_JV_WITH_ARREAR;
        }

        $paymentMethodCount =  $payment['cash'] > 0 ? 1 : 0;
        $paymentMethodCount += $payment['credit_card'] > 0 ? 1 : 0;
        $paymentMethodCount += $payment['debit_card'] > 0 ? 1 : 0;

        return $paymentMethodCount > 1 ? static::VOUCHER_JV_ONLY : static::VOUCHER_RECEIPT_ONLY;
    }

    /**
     * It prepares data for a single voucher that is either CRV or BRV. The
     * prepared data is ready to be inserted into cashbooks, cashbook_entries
     * tables.
     *
     * @param int $clientId
     * @param string $voucherCategory
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array|null $taxes
     * @param array $data
     * @return array contains two keys cashbook and entries
     * @throws \Paulina\Boooking\Exceptions\BillableNotFoundException
     */
    private function prepareReceiptVoucher(
        int $clientId,
        Collection $bookings,
        Collection $products,
        ?array $taxes,
        array $data
    ): array {
        $txType = $data['payment']['cash'] > 0 ? Cashbook::TX_CRV : Cashbook::TX_BRV;
        $cashbook = $this->prepareCashbook($clientId, $txType, $data);

        $entries1 = $this->debitCashBalance($data['payment']['cash']);
        $entries2 = $this->debitBankBalances($data['payment']);
        $entries3 = $this->debitExpenditures($data);
        $entries4 = $this->creditIncomeAndLiabilities($bookings, $products, $taxes, $data);

        $entries = collect($entries1)->concat($entries2)->concat($entries3)->concat($entries4);

        return ['cashbook' => $cashbook, 'entries' => $entries->toArray(), 'arrear' => null];
    }

    /**
     * It prepares data for a JV voucher. A JV voucher is created when payment
     * is made using multiple payment methods. The combination of JV, CRV and
     * BRV vouchers are created in this case. The prepared data is ready to be
     * inserted into cashbooks, cashbook_entries, and customer_arrears tables.
     *
     * @param int $clientId
     * @param string $voucherCategory
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array|null $taxes
     * @param array $data
     * @return array contains three keys cashbook, entries and arrear
     * @throws
     */
    private function prepareJvVouchers(
        int $clientId,
        string $voucherCategory,
        Collection $bookings,
        Collection $products,
        ?array $taxes,
        array $data
    ): array {
        $vouchers = [];

        //prepare jv cashbook, journel entries, and add to vouchers
        $cashbook = $this->prepareCashbook($clientId, Cashbook::TX_JV, $data);
        $entries1 = $this->debitReceivable($data['total']);
        $entries2 = $this->debitExpenditures($data);
        $entries3 = $this->creditIncomeAndLiabilities($bookings, $products, $taxes, $data);
        $entries = collect($entries1)->concat($entries2)->concat($entries3)->toArray();
        $arrear = $this->prepareCustomerArrear($cashbook, $entries, $voucherCategory);
        $vouchers[] = ['cashbook' => $cashbook, 'entries' => $entries, 'arrear' => $arrear];

        //prepare crv cashbook, journel entries, and add to vouchers
        if ($data['payment']['cash'] > 0) {
            $cashbook = $this->prepareCashbook($clientId, Cashbook::TX_CRV, $data);
            $entries1 = $this->debitCashBalance($data['payment']['cash']);
            $entries2 = $this->creditReceivable($data['payment']['cash']);
            $entries = collect($entries1)->concat($entries2)->toArray();
            $arrear = $this->prepareCustomerArrear($cashbook, $entries, $voucherCategory);
            $vouchers[] = ['cashbook' => $cashbook, 'entries' => $entries, 'arrear' => $arrear];
        }

        //prepare brv cashbook, journel entries, and add to vouchers
        if ($data['payment']['credit_card'] > 0 || $data['payment']['debit_card'] > 0) {
            $cashbook = $this->prepareCashbook($clientId, Cashbook::TX_BRV, $data);
            $entries1 = $this->debitBankBalances($data['payment']);
            $entries2 = $this->creditReceivable(collect($entries1)->sum('debit'));
            $entries = collect($entries1)->concat($entries2)->toArray();
            $arrear = $this->prepareCustomerArrear($cashbook, $entries, $voucherCategory);
            $vouchers[] = ['cashbook' => $cashbook, 'entries' => $entries, 'arrear' => $arrear];
        }

        return $vouchers;
    }

    /**
     * It looks for CONSIDER_GOOD head in the general journel to prepare data
     * for customer_arrears. It is believed to have only one CONSIDER_GOOD in
     * a single voucher. If it is found more than once then only the last found
     * value of CONSIDER_GOOD will added to arrears.
     *
     * @param array $cashbook
     * @param array $entries
     * @param string $voucherCategory
     * @return null|array an arrear against a single voucher or a null
     */
    private function prepareCustomerArrear(array $cashbook, array $entries, string $voucherCategory): ?array
    {
        if ($voucherCategory != static::VOUCHER_JV_WITH_ARREAR) {
            return null;
        }

        $arrear = ['is_adjustment' => $cashbook['is_adjustment'], 'customer_id' => $cashbook['customer_id']];
        foreach ($entries as $journel) {
            if (Arr::exists($journel, 'dr_id') && $journel['dr_id'] === CoaLevel3::CONSIDER_GOOD) {
                $arrear['receivable_amount'] = $journel['debit'];
                $arrear['received_amount'] = 0;
            }
            if (Arr::exists($journel, 'cr_id') && $journel['cr_id'] === CoaLevel3::CONSIDER_GOOD) {
                $arrear['receivable_amount'] = 0;
                $arrear['received_amount'] = $journel['credit'];
            }
        }

        return $arrear;
    }

    /**
     * prepares the data for a single record of cashbook table.
     *
     * @param int $clientId
     * @param string $txType transaction type
     * @param array $data
     * @return array the data for cashbook table
     */
    private function prepareCashbook(int $clientId, string $txType, array $data): array
    {
        return [
            'tx_type' => $txType,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $this->authUser->name,
            'is_adjustment' => false,   //default value
            'customer_id' => $data['customer_id'],
            'user_id' => $this->authUser->id,
            'client_id' => $clientId,
        ];
    }

    /**
     * prepares the data for a single debit entry into cashbook_entries table.
     * It caters only CASH_IN_HAND head of chart of account.
     *
     * @param float $amount
     * @return array the data for cashbook_entries table or an empty
     */
    private function debitCashBalance(float $amount): array
    {
        if ($amount == 0) {
            return [];
        }

        return [['debit' => $amount, 'dr_id' => CoaLevel3::CASH_IN_HAND]];
    }

    /**
     * prepares the data for a debit entries into cashbook_entries table. It caters
     * all the heads of "Bank Balances". Currently, it takes CREDIT_CARD and
     * DEBIT_CARD into consideration. It also prepares entries for bank charges
     * if any charges for the use credit card or debit card are configured.
     *
     * @param array $payment contains information e.g cash, credit_card or etc.
     * @return array the data for cashbook_entries table or an empty
     */
    private function debitBankBalances(array $payment): array
    {
        $entries = [];
        if ($payment['credit_card'] > 0) {
            $expense = round($payment['credit_card'] * $this->coreConfig[CoreConfig::SPAN_RATE_CC] / 100, 2);
            $debit = round($payment['credit_card'] - $expense, 2);
            $entries[] = ['debit' => $debit, 'dr_id' => CoaLevel3::CREDIT_CARD];
            if ($expense) {
                $entries[] = ['debit' => $expense, 'dr_id' => CoaLevel3::BANK_CHARGES_CREDIT_CARD];
            }
        }

        if ($payment['debit_card'] > 0) {
            $expense = round($payment['debit_card'] * $this->coreConfig[CoreConfig::SPAN_RATE_DC] / 100, 2);
            $debit = round($payment['debit_card'] - $expense, 2);
            $entries[] = ['debit' => $debit, 'dr_id' => CoaLevel3::DEBIT_CARD];
            if ($expense) {
                $entries[] = ['debit' => $expense, 'dr_id' => CoaLevel3::BANK_CHARGES_DEBIT_CARD];
            }
        }

        return $entries;
    }

    /**
     * It caters DISCOUNT, PROMOTION heads of chart of account as of now. If
     * discount or a promotion is applied then prepares the data for the debit
     * entries into cashbook_entries table.
     *
     * @param array $data
     * @return array the data for cashbook_entries table or an empty
     */
    private function debitExpenditures(array $data): array
    {
        $entries = [];
        if ($data['discount']) {
            $discount = $data['discount'];
            $entries[] = ['debit' => $discount['amount'], 'dr_id' => CoaLevel3::DISCOUNT, 'discount_id' => $discount['id']];
        }

        if ($data['promotion']) {
            $promotion = $data['promotion'];
            $entries[] = ['debit' => $promotion['amount'], 'dr_id' => CoaLevel3::PROMOTION, 'promotion_id' => $promotion['id']];
        }

        // if ($data['package']) {
        //     $package = $data['package'];
        //     $entries[] = ['debit' => $package['amount'], 'dr_id' => CoaLevel3::package, 'package_id' => $package['id']];
        // }

        return $entries;
    }

    /**
     * It caters CONSIDER_GOOD head of chart of account only and prepares the
     * data for a debit entry into cashbook_entries table.
     *
     * @param float $amount
     * @return array the data for cashbook_entries table
     */
    private function debitReceivable(float $amount): array
    {
        return [['debit' => $amount, 'dr_id' => CoaLevel3::CONSIDER_GOOD]];
    }

    /**
     * It caters the income and liabilities heads of chart of account which
     * are SALON_SERVICE, SPA_SERVICE, PRODUCT_SALE, GST_PAYABLE, VAT_PAYABLE,
     * and OTHER_TAXES_PAYABLE. If no liability is increased then, it does not
     * add the data for payable heads. It prepares the data if a product or a
     * service is sold. Only a sold item can increase the liability.
     *
     * @param \Illuminate\Database\Eloquent\Collection $bookings
     * @param \Illuminate\Database\Eloquent\Collection $products
     * @param array|null $taxes
     * @param array $data
     * @return array the data for cashbook_entries table
     */
    private function creditIncomeAndLiabilities(Collection $bookings, Collection $products, ?array $taxes, array $data): array
    {
        $salonOrSpaHeads = [IncomeSource::SALON => CoaLevel3::SALON_SERVICE, IncomeSource::SPA => CoaLevel3::SPA_SERVICE];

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
            $entry['credit'] = $product['final_price'];
            $entry['cr_id'] = CoaLevel3::PRODUCT_SALE;
            $entry['product_id'] = $stockStatus->product_id;

            $productEntries[] = $entry;
        }

        $taxEntries = [];
        if ($taxes && $taxes['gst']['amount']) {
            $taxEntries[] = ['credit' => $taxes['gst']['amount'], 'cr_id' => CoaLevel3::GST_PAYABLE];
        }
        if ($taxes && $taxes['vat']['amount']) {
            $taxEntries[] = ['credit' => $taxes['vat']['amount'], 'cr_id' => CoaLevel3::VAT_PAYABLE];
        }
        if ($taxes && $taxes['other']) {
            foreach ($taxes['other'] as $tax) {
                $taxEntries[] = [
                    'credit' => $tax['amount'],
                    'cr_id' => CoaLevel3::OTHER_TAXES_PAYABLE,
                    'tax_id' => $tax['id']
                ];
            }
        }

        return collect($serviceEntries)->concat($productEntries)->concat($taxEntries)->toArray();
    }

    /**
     * It caters CONSIDER_GOOD head of chart of account only and prepares the
     * data for a credit entry into cashbook_entries table.
     *
     * @param float $amount
     * @return array the data for cashbook_entries table
     */
    private function creditReceivable(float $amount): array
    {
        return [['credit' => $amount, 'cr_id' => CoaLevel3::CONSIDER_GOOD]];
    }

    /**
     * ensures the debit amount equals credit amount for each voucher
     *
     * @param array $vouchers
     * @throws \Paulina\Boooking\Exceptions\InvalidJournalException
     */
    private function checkGeneralJournalHealth(array $vouchers)
    {
        foreach ($vouchers as $voucher) {
            $credit = collect($voucher['entries'])->sum('credit');
            $debit = collect($voucher['entries'])->sum('debit');

            if (round($credit, 2) !== round($debit, 2)) {
                $message = trans('system.bill.invalid_journal', ['debit' => $debit, 'credit' => $credit]);
                throw new InvalidJournalException($message);
            }
        }
    }
}
