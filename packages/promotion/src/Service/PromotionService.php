<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use App\Models\Promotion;
use Paulina\Promotion\Util\Constant;

/**
 * Class PromotionService
 * @package Paulina\Promotion\Service
 * @author Abdul Wadood
 */
class PromotionService
{
    /**
     * it finds if the rule criteria is applicable to sold items.
     *
     * @param array $cart
     * @param array $conditions
     * @param string|null $aggregator
     * @param bool|null $outcome
     * @return bool
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function isApplicable(Promotion $promotion, array $services, array $products): bool
    {
        $applicable = false;
        return $applicable;
    }
}
