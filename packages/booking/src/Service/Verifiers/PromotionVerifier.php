<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use App\Models\Promotion;
use Illuminate\Support\Collection;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Only one promotion can be applied to a bill. It ensures the promotion is
 * applicable and belongs to the client and the promotion amount is calculated
 * correctly.
 *
 * @package Paulina\Booking\Service\Verifiers
 * @author Abdul Wadood
 */
class PromotionVerifier
{
    private IBillRepository $billRepository;

    public function __construct(IBillRepository $billRepository)
    {
        $this->billRepository = $billRepository;
    }

    /**
     * Only one promotion should be applied to a bill, however, it is allowed to
     * apply more than one promotion. It ensures the promotions are applicable
     * and belongs to the client and the promotion amount is calculated
     * correctly.
     *
     * @param int $clientId
     * @param array|null $promtionToApply
     * @param array $bookingsToBill
     * @param array $productsToBill
     * @return \App\Models\Promotion the promotion
     * @throws \Illuminate\Auth\Access\AuthorizationException if promotion does
     * not belong to client or is a discontinued promotion
     * @throws \Paulina\Booking\Exceptions\CalcMismatchException if the calculated
     * amount mismatches with amount in <var>$promtionToApply</var>
     */
    public function verify(int $clientId, ?array $promtionToApply, array $bookingsToBill, array $productsToBill): ?Collection
    {
        // do not proceed if there is no promotion to apply
        if (!$promtionToApply || count($promtionToApply) === 0) {
            return null;
        }
    }
}
