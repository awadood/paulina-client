<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Promotion\Service\PromotionService;

/**
 * One or more promotions can be applied to a bill. It ensures the promotions
 * are applicable and belongs to the client and the total promotion amount is
 * calculated correctly.
 *
 * @package Paulina\Booking\Service\Verifiers
 * @author Abdul Wadood
 */
class PromotionVerifier
{
    private PromotionService $promotionService;

    public function __construct(PromotionService $promotionService)
    {
        $this->promotionService = $promotionService;
    }

    /**
     * Only one promotion should be applied to a bill, however, it is allowed
     * to apply more than one promotion. It ensures the promotions are
     * applicable and belongs to the client and the total promotion amount is
     * calculated correctly.
     *
     * @param int $clientId
     * @param Illuminate\Database\Eloquent\Collection $bookings the billable bookings
     * @param Illuminate\Database\Eloquent\Collection $products the billable products
     * @param array $data the request payload. customer_id, tx_date and promotion is in use.
     * @return Illuminate\Database\Eloquent\Collection the applied promotions
     * @throws \Illuminate\Auth\Access\AuthorizationException if a promotion
     * does not belong to client or is a discontinued promotion.
     * @throws \Paulina\Booking\Exceptions\CalcMismatchException if the calculated
     * amount mismatches with amount in <var>$promtionToApply</var>
     */
    public function verify(int $clientId, Collection $bookings, Collection $products, array $data): ?array
    {
        // do not proceed if there is no promotion to apply
        if (!$data['promotion']) {
            return null;
        }

        $serviceIds = $bookings->pluck('service_id')->all();
        $productIds = $products->pluck('product_id')->all();
        $quantities = collect($data['products'])->mapWithKeys(function (array $product) {
            return [$product['product_id'] => $product['quantity']];
        })->toArray();
        $promotionIds = collect($data['promotion']['promotions'])->map(function ($promotion) {
            return $promotion['id'];
        })->toArray();

        $appliedPromotions = $this->promotionService->calculatePromotionAmount(
            $clientId,
            $data['customer_id'],
            Carbon::createFromFormat('Y-m-d', $data['tx_date']),
            $serviceIds,
            $productIds,
            $quantities,
            $promotionIds
        );

        if (round($appliedPromotions['total'], 2) !== round($data['promotion']['total'], 2)) {
            $args = [
                'item' => 'promotion',
                'payloadAmount' => round($data['promotion']['total'], 2),
                'systemAmount' => round($appliedPromotions['total'], 2),
            ];
            throw new CalcMismatchException(trans('system.bill.calc_mismatch', $args));
        }

        return $appliedPromotions;
    }
}
