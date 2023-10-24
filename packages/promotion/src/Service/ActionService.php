<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use Illuminate\Support\Arr;
use Paulina\Promotion\Util\Constant;

/**
 * Class ActionService
 * @package Paulina\Promotion\Service
 * @author Abdul Wadood
 */
class ActionService
{
    private static array $productsOrServices = [
        'products' => Constant::CONDITION_PRODUCT,
        'services' => Constant::CONDITION_SERVICE,
    ];

    /**
     * it applies the discount actions on the sold items.
     *
     * @param array $cart
     * @param array $conditions
     * @return float the calculated amount of discount
     */
    public function evaluate(array $cart, array $actions): float
    {
        $discount = 0;
        foreach ($actions as $action) {
            $groupIds = collect(Arr::has($action[$action['on']], 'group_ids') ? $action[$action['on']]['group_ids'] : []);
            $ids = collect(Arr::has($action[$action['on']], 'ids') ? $action[$action['on']]['ids'] : []);

            foreach ($cart[self::$productsOrServices[$action['on']]] as $soldItem) {
                //if sold item is eligible for discount
                if ($groupIds->contains($soldItem->group_id) || $ids->contains($soldItem->id)) {
                    //TODO consider adding discount details for each action and sold item
                    switch ($action['discount_type']) {
                        case Constant::ACTION_DISCOUNT_TYPE_FIXED:
                            $discount += $action['discount_value'];
                            break;
                        case Constant::ACTION_DISCOUNT_TYPE_NEW_PRICE:
                            $discount += $soldItem->retail_price - $action['discount_value'];
                            break;
                        case Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE:
                            $discount += round($soldItem->retail_price * $action['discount_value'] / 100, 2);
                            break;
                    }
                }
            }
        }

        return round($discount, 2);
    }
}
