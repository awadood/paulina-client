<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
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
                    $soldQty = $this->getQuantity($soldItem, $cart[Constant::PRODUCT_QUANTITY]);
                    $amount = $this->calculateDiscount($this->getRetailPrice($soldItem), $action);
                    $discount = $discount + round($amount * $soldQty, 2);
                }
            }
        }

        return round($discount, 2);
    }

    private function getQuantity(Model $soldItem, array $quantities): float
    {
        if ($soldItem instanceof Product) {
            return $quantities[$soldItem->id];
        }

        return 1;
    }

    private function getRetailPrice(Model $soldItem): float
    {
        if ($soldItem instanceof Product) {
            return $soldItem->stockItemStatus->retail_price;
        } else if ($soldItem instanceof Service) {
            return $soldItem->retail_price;
        }

        return 0;
    }

    private function calculateDiscount(float $retailPrice, array $action): float
    {
        $dicount = 0;
        switch ($action['discount_type']) {
            case Constant::ACTION_DISCOUNT_TYPE_FIXED:
                $discount = $action['discount_value'];
                break;
            case Constant::ACTION_DISCOUNT_TYPE_NEW_PRICE:
                $discount = $retailPrice - $action['discount_value'];
                break;
            case Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE:
                $discount = $retailPrice * $action['discount_value'] / 100;
                break;
        }

        return round((float) $discount, 2);
    }
}
