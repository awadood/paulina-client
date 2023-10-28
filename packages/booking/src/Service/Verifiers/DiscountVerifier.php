<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use App\Models\Discount;
use App\Models\DiscountType;
use Illuminate\Auth\Access\AuthorizationException;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Only one discount can be applied to a bill. It ensures the discount belongs
 * to the client and the discount amount is calculated correctly.
 *
 * @package Paulina\Booking\Service\Verifiers
 * @author Abdul Wadood
 */
class DiscountVerifier
{
    private IBillRepository $billRepository;

    public function __construct(IBillRepository $billRepository)
    {
        $this->billRepository = $billRepository;
    }

    /**
     * Only one discount can be applied to a bill. It ensures the discount belongs
     * to the client and the discount amount is calculated correctly.
     *
     * @param int $clientId
     * @param float $subtotal
     * @param array|null $discountToApply
     * @return \App\Models\Discount the discount
     * @throws \Illuminate\Auth\Access\AuthorizationException if discount does
     * not belong to client or is a discontinued discount
     */
    public function verify(int $clientId, float $subtotal, ?array $discountToApply): ?Discount
    {
        // do not proceed if there is no discount to apply
        if (!$discountToApply) {
            return null;
        }

        $discount = $this->billRepository->findApplicableDiscount($clientId, $discountToApply['id']);
        if (!$discount) {
            throw new AuthorizationException();
        }

        $amount = 0;
        if ($discount->discount_type_code === DiscountType::FIXED) {
            $amount = $discount->amount;
        } else if ($discount->discount_type_code === DiscountType::PERCENTAGE) {
            $amount = $subtotal * $discount->amount / 100;
        }

        if (round($amount, 2) !== round($discountToApply['amount'], 2)) {
            $args = [
                'item' => 'discount',
                'payloadAmount' => round($discountToApply['amount'], 2),
                'systemAmount' => round($amount, 2),
            ];
            throw new CalcMismatchException(trans('system.bill.calc_mismatch', $args));
        }

        return $discount;
    }
}
