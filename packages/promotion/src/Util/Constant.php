<?php

declare(strict_types=1);

namespace Paulina\Promotion\Util;

/**
 * Class Constant
 * @package App\Util
 * @author Abdul Wadood
 */
class Constant
{
    public const RULE_CONDITIONS = 'conditions';
    public const RULE_ACTIONS = 'actions';

    public const CONDITION_COMBINE = 'rule_condition_combine';
    public const CONDITION_SERVICE = 'rule_condition_service';
    public const CONDITION_PRODUCT = 'rule_condition_product';
    public const CONDITION_CUSTOMER = 'rule_condition_customer';

    public const AGGREGATOR_ALL = 'all';
    public const AGGREGATOR_ANY = 'any';

    public const ACTION_DISCOUNT_TYPE_FIXED = 'fixed';
    public const ACTION_DISCOUNT_TYPE_PERCENTAGE = 'percentage';
    public const ACTION_DISCOUNT_TYPE_NEW_PRICE = 'new_price';

    public const PRODUCT_QUANTITY = 'product_quantities';
}
