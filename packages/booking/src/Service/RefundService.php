<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use App\Models\BillRefund;
use App\Models\Cashbook;
use App\Models\CoaLevel3;
use App\Models\CoreConfig;
use App\Models\DiscountType;
use App\Models\IncomeSource;
use App\Models\PaymentStatus;
use App\Models\User;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Carbon\Carbon;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Exceptions\RefundException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * RefundService assists preparing the data for inserting into database. It
 * applies validation checks over the calculation and ensures the legal access
 * of models.
 *
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class RefundService
{
    private IBillRepository $billRepository;
    private ICoreConfigDataRepository $coreConfigRepository;

    private User $authUser;
    private array $coreConfig;

    public function __construct(IBillRepository $billRepository, ICoreConfigDataRepository $coreConfigRepository)
    {
        $this->billRepository = $billRepository;
        $this->coreConfigRepository = $coreConfigRepository;
    }

    /**
     * It refunds items (products or services) of a bill. The process involves
     * inserting records into the tables: bill_refunds, cashbooks,
     * cashbook_entries, and updates payment information of the bills, bookings,
     * product_stock_item_statuses.
     *
     * @param int $clientId
     * @param \App\Models\User $user
     * @param array $data
     * @return array
     */
    public function refund(int $clientId, User $user, array $data): BillRefund
    {
        if (count($data['services']) === 0 && count($data['products']) === 0) {
            throw new BillableNotFoundException(trans('system.bill.no_item_found'));
        }

        /** @var \App\Models\Bill $bill */
        $bill = $this->billRepository->findBill($clientId, $data['bill_id']);
        if (!$bill) {
            throw new RefundException(trans('system.refund.bill_not_found'));
        }

        $this->authUser = $user;
        $this->coreConfig = $this->coreConfigRepository->getCoreConfigData($clientId);

        $bookings = $this->verifyItemsToRefund($bill->bookings_serialized, $data['services'], 'id');
        $products = $this->verifyItemsToRefund($bill->products_serialized, $data['products'], 'product_id');
        $discount = $this->verifyDiscount($bookings, $products, $bill->discount_serialized, $data['discount'], $data['subtotal']);
        $promotion = $this->verifyPromotion($bookings, $products, $bill->promotion_serialized, $data['promotion']);
        $taxes = $this->verifyTaxes($bill->taxes_serialized, $data);

        $billRefund = $this->prepareBillRefund($bookings, $products, $discount, $promotion, $taxes, $data);

        $voucher = $this->preparePaymentVoucher($clientId, $bill->customer_id, $bookings, $products, $taxes, $data);

        $this->checkGeneralJournalHealth($voucher);

        for ($i = 0; $i < count($bookings); $i++) {
            $bookings[$i]['payment_status'] = PaymentStatus::REFUNDED;
        }

        return $this->billRepository->refund($billRefund, $voucher, $bookings, $products);
    }

    /**
     * It ensures the services or products to refund must exist in the billed
     * items. All the found services or products to refund are returned.
     *
     * @param string|null $serializedItems
     * @param array $servicesOrProducts
     * @param string $itemId the id of products and services. id or product_id
     * @return array the services or products to refund
     * @throws \Paulina\Booking\Exceptions\RefundException if a service or product
     * does not exist in the billed items
     */
    private function verifyItemsToRefund(?string $serializedItems, array $servicesOrProducts, string $itemId): array
    {
        $items = $serializedItems ? unserialize($serializedItems) : null;
        $itemsToRefund = [];
        foreach ($servicesOrProducts as $serviceOrProductId) {
            $found = collect($items ?? [])->first(function ($item) use ($serviceOrProductId, $itemId) {
                return $item[$itemId] == $serviceOrProductId;
            });

            if (!$found) {
                throw new RefundException(trans('system.refund.item_not_found'));
            }

            $itemsToRefund[] = $found;
        }

        return $itemsToRefund;
    }

    /**
     * It ensures the discount amount is calculated correctly. If a discount of
     * fixed amount is applied on bill, nothing can be refunded.
     *
     * @param array $bookings the bookings to refund
     * @param array $products the products to refund
     * @param string|null $serializedDiscount the serialized discount
     * @param float $amount the pre-calculated discount amount
     * @param float $subtotal the pre-calculated discount amount
     * @return array the discount to refund
     * @throws \Paulina\Booking\Exceptions\CalcMismatchException
     * @throws \Paulina\Booking\Exceptions\RefundException if violation of the refund policy
     */
    private function verifyDiscount(
        array $bookings,
        array $products,
        ?string $serializedDiscount,
        float $amount,
        float $subtotal
    ): array|null {
        $discount = $serializedDiscount ? unserialize($serializedDiscount) : null;
        if ($discount && $discount['discount_type_code'] !== DiscountType::PERCENTAGE) {
            throw new RefundException(trans('system.refund.ineligible_discount'));
        }

        $totalAmount = collect($bookings)->sum('final_price');
        $totalAmount += collect($products)->sum('final_price');
        $discountToRefund = $discount ? $totalAmount * $discount['amount'] / 100 : 0;

        if (round($discountToRefund, 2) !== round($amount, 2) || round($totalAmount, 2) !== round($subtotal, 2)) {
            throw new CalcMismatchException;
        }

        return $discount;
    }

    /**
     * If any product or service belong to a promotion applied, the item cannot
     * be refunded.
     *
     * @param array $bookings the bookings to refund
     * @param array $products the products to refund
     * @param string|null $serializedPromotion the unserialized promotion
     * @param float $amount the pre-calculated promotion amount
     * @return array|null the promotion to refund
     * @throws \Paulina\Booking\Exceptions\CalcMismatchException
     * @throws \Paulina\Booking\Exceptions\RefundException if violation of the refund policy
     */
    private function verifyPromotion(array $bookings, array $products, ?string $serializedPromotion, float $amount): array|null
    {
        $promotion = $serializedPromotion ? unserialize($serializedPromotion) : null;

        //TODO check if items to refund belong to a promotion
        if (count($promotion) > 0) {
            throw new RefundException(trans('system.refund.promotional_item'));
        }

        return $promotion;
    }

    /**
     * It ensures the tax amount is calculated correctly. If a tax of fixed
     * amount is applied on bill, that tax will not be refunded.
     *
     * @param array $bookings the bookings to refund
     * @param array $products the products to refund
     * @param string|null $serializedPromotion the unserialized promotion
     * @param float $amount the pre-calculated promotion amount
     * @return array|null the promotion to refund
     * @throws \Paulina\Booking\Exceptions\CalcMismatchException
     * @throws \Paulina\Booking\Exceptions\RefundException if violation of the refund policy
     */
    private function verifyTaxes(?string $serializedTaxes, array $data): array|null
    {
        $taxes = $serializedTaxes ? unserialize($serializedTaxes) : [];
        $taxable = $data['subtotal'] - $data['discount'] - $data['promotion'];
        $gst = round($taxable * $this->coreConfig[CoreConfig::GST_RATE] / 100, 2);
        $vat = round($taxable * $this->coreConfig[CoreConfig::VAT_RATE] / 100, 2);
        $otherTaxAmount = 0;
        $refundedTaxPayables = [];
        $other = [];
        foreach ($taxes['models'] as $tax) { //TODO handle empty array
            $payable = round($tax['is_percentage'] ? $taxable * $tax['amount'] / 100 : 0, 2);
            $otherTaxAmount += $payable;
            if ($payable == 0) {
                $refundedTaxPayables[] = $tax;
                $other[] = ['id' => $tax['id'], 'amount' => $payable];
            }
        }

        //total tax caculated
        $totalTax = round($gst + $vat + $otherTaxAmount, 2);

        if ($totalTax == 0) {
            return null;
        }

        if (!$data['tax'] || round($data['tax'], 2) != $totalTax) {
            $args = [
                'item' => 'tax',
                'payloadAmount' => $data['tax'],
                'systemAmount' => $totalTax,
            ];
            throw new CalcMismatchException(trans('system.bill.calc_mismatch', $args));
        }

        return [
            'gst' => ['rate' => $this->coreConfig[CoreConfig::GST_RATE], 'amount' => $gst],
            'vat' => ['rate' => $this->coreConfig[CoreConfig::VAT_RATE], 'amount' => $vat],
            'other' => $other,
            'models' => $refundedTaxPayables,
            'total_tax' => $totalTax,
        ];
    }

    /**
     * prepares the data ready to be inserted into bill_refunds table.
     *
     * @param array $bookings
     * @param array $products
     * @param array $discount
     * @param array $promotion
     * @param array $taxes
     * @param array $data
     * @return array
     */
    private function prepareBillRefund(
        array $bookings,
        array $products,
        array $discount,
        array $promotion,
        array $taxes,
        array $data
    ): array {
        return [
            'refund_date' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'subtotal' => $data['subtotal'],
            'discount' => $data['discount'],
            'promotion' => $data['promotion'],
            'tax' => $data['tax'],
            'total_refunded' => round($data['subtotal'] - $data['subtotal'], 2),
            'notes' => $data['reason'],
            'user_name' => $this->authUser->name,
            'bookings_serialized' => $bookings ? serialize($bookings) : null,
            'discount_serialized' => $discount ? serialize($discount) : null,
            'promotion_serialized' => $promotion ? serialize($promotion) : null,
            'products_serialized' => $products ? serialize($products) : null,
            'taxes_serialized' => $taxes ? serialize($taxes) : null,
            'package_serialized' => null,
            'bill_id' => $data['bill_id'],
            'package_id' => null,
            'user_id' => $this->authUser->id,
        ];
    }

    /**
     * It prepares data for a JV voucher. A JV voucher is created when payment
     * is made using multiple payment methods. The combination of JV, CRV and
     * BRV vouchers are created in this case. The prepared data is ready to be
     * inserted into cashbooks, cashbook_entries, and customer_arrears tables.
     *
     * @param int $clientId
     * @param int $customerId
     * @param array $bookings
     * @param array $products
     * @param array|null $taxes
     * @param array $data
     * @return array contains three keys cashbook, entries and arrear
     * @throws
     */
    private function preparePaymentVoucher(
        int $clientId,
        int $customerId,
        array $bookings,
        array $products,
        ?array $taxes,
        array $data
    ): array {
        //prepare cpv cashbook, journel entries, and add to vouchers
        $cashbook = $this->prepareCashbook($clientId, Cashbook::TX_CPV, $customerId, $data);
        $entries1 = $this->debitIncomeAndLiabilities($bookings, $products, $taxes);
        $entries2 = $this->creditCashBalance($data['total']);
        $entries3 = $this->creditExpenditures($data);
        $entries = collect($entries1)->concat($entries2)->concat($entries3)->toArray();

        return ['cashbook' => $cashbook, 'entries' => $entries];
    }

    /**
     * prepares the data for a single record of cashbook table.
     *
     * @param int $clientId
     * @param int $customerId
     * @param string $txType transaction type
     * @param array $data
     * @return array the data for cashbook table
     */
    private function prepareCashbook(int $clientId, string $txType, int $customerId, array $data): array
    {
        return [
            'tx_type' => $txType,
            'tx_date' => $data['tx_date'],
            'tx_year_month' => (int) Carbon::parse($data['tx_date'])->format('Ym'),
            'narration' => trans('system.bill.narration'),
            'user_name' => $this->authUser->name,
            'is_adjustment' => false,   //default value
            'customer_id' => $customerId,
            'user_id' => $this->authUser->id,
            'client_id' => $clientId,
        ];
    }

    /**
     * It caters the income and liabilities heads of chart of account which
     * are SALON_SERVICE, SPA_SERVICE, PRODUCT_SALE, GST_PAYABLE, VAT_PAYABLE,
     * and OTHER_TAXES_PAYABLE. If no liability is increased then, it does not
     * add the data for payable heads. It prepares the data if a product or a
     * service is sold. Only a sold item can increase the liability.
     *
     * @param array $bookings
     * @param array $products
     * @param array|null $taxes
     * @return array the data for cashbook_entries table
     */
    private function debitIncomeAndLiabilities(array $bookings, array $products, ?array $taxes): array
    {
        $salonOrSpaHeads = [IncomeSource::SALON => CoaLevel3::SALON_SERVICE, IncomeSource::SPA => CoaLevel3::SPA_SERVICE];

        $serviceEntries = [];
        foreach ($bookings as $booking) {
            $entry = [];
            $entry['debit'] = $booking['final_price'];
            $entry['dr_id'] = $salonOrSpaHeads[$booking['income_source_code']];
            $entry['service_id'] = $booking['service_id'];

            $serviceEntries[] = $entry;
        }

        $productEntries = [];
        foreach ($products as $product) {
            $entry = [];
            $entry['debit'] = $product['final_price'];
            $entry['dr_id'] = CoaLevel3::PRODUCT_SALE;
            $entry['product_id'] = $product['product_id'];

            $productEntries[] = $entry;
        }

        $taxEntries = [];
        if ($taxes && $taxes['gst']['amount']) {
            $taxEntries[] = ['debit' => $taxes['gst']['amount'], 'dr_id' => CoaLevel3::GST_PAYABLE];
        }
        if ($taxes && $taxes['vat']['amount']) {
            $taxEntries[] = ['debit' => $taxes['vat']['amount'], 'dr_id' => CoaLevel3::VAT_PAYABLE];
        }
        if ($taxes && $taxes['other']) {
            foreach ($taxes['other'] as $tax) {
                $taxEntries[] = [
                    'debit' => $tax['amount'],
                    'dr_id' => CoaLevel3::OTHER_TAXES_PAYABLE,
                    'tax_id' => $tax['id']
                ];
            }
        }

        return collect($serviceEntries)->concat($productEntries)->concat($taxEntries)->toArray();
    }

    /**
     * prepares the data for a single debit entry into cashbook_entries table.
     * It caters only CASH_IN_HAND head of chart of account.
     *
     * @param float $amount
     * @return array the data for cashbook_entries table or an empty
     */
    private function creditCashBalance(float $amount): array
    {
        if ($amount == 0) {
            return [];
        }

        return [['credit' => $amount, 'cr_id' => CoaLevel3::CASH_IN_HAND]];
    }

    /**
     * It caters DISCOUNT, PROMOTION heads of chart of account as of now. If
     * discount or a promotion is applied then prepares the data for the credit
     * entries into cashbook_entries table.
     *
     * @param array $data
     * @return array the data for cashbook_entries table or an empty
     */
    private function creditExpenditures(array $data): array
    {
        $entries = [];
        if ($data['discount']) {
            $discount = $data['discount'];
            $entries[] = ['credit' => $discount['amount'], 'cr_id' => CoaLevel3::DISCOUNT, 'discount_id' => $discount['id']];
        }

        if ($data['promotion']) {
            $promotion = $data['promotion'];
            $entries[] = ['credit' => $promotion['amount'], 'cr_id' => CoaLevel3::PROMOTION, 'promotion_id' => $promotion['id']];
        }

        // if ($data['package']) {
        //     $package = $data['package'];
        //     $entries[] = ['credit' => $package['amount'], 'cr_id' => CoaLevel3::package, 'package_id' => $package['id']];
        // }

        return $entries;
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
