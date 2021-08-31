<?php
declare(strict_types=1);

namespace App\Util;

/**
 * Class Constant
 * @package App\Util
 * @author Abdul Wadood
 */
class Constant
{
    public const SUNDAY = 'Sunday';
    public const MONDAY = 'Monday';
    public const TUESDAY = 'Tuesday';
    public const WEDNESDAY = 'Wednesday';
    public const THURSDAY = 'Thursday';
    public const FRIDAY = 'Friday';
    public const SATURDAY = 'Saturday';
    public const INCOME_SALON = 'SALON';
    public const INCOME_SPA = 'SPA';
    public const INCOME_PRODUCT = 'PRODUCT';

    public const CONFIG_CURRENCY = 'CURRENCY';
    public const CONFIG_FY_START_MONTH = 'FISCAL_YEAR_START_MONTH';
    public const CONFIG_MONTH_CLOSING_DATE = 'MONTH_CLOSING_DATE';
    public const CONFIG_TIME_SLOT_LENGTH = 'TIME_SLOT_LENGTH';
    public const CONFIG_TIME_ZONE = 'TIME_ZONE';
    public const CONFIG_COLOR_CODE = 'COLOR_CODE';
    public const CONFIG_SPAN_RATE_CC = 'CREDIT_CARD_RATE';
    public const CONFIG_SPAN_RATE_DC = 'DEBIT_CARD_RATE';
    public const CONFIG_GST_RATE = 'GST_RATE';
    public const CONFIG_VAT_RATE = 'VAT_RATE';

    public const ROLE_ADMIN = 'admin';
    public const ROLE_CLIENT = 'client';
    public const ROLE_EMPLOYEE = 'employee';

    public const AMOUNT_FIXED = 'FIXED';
    public const AMOUNT_PERCENTAGE = 'PERCENTAGE';
    public const SCHEDULE_HOLIDAY = 'HOLIDAY';
    public const SCHEDULE_DATE = 'DATE';
    public const SCHEDULE_DAY = 'DAY';
    public const SCHEDULE_DEFAULT = 'DEFAULT';

    public const USER_STATUS_ACTIVE = 'ACTIVE';
    public const USER_STATUS_TERMINATED = 'TERMINATED';
    public const USER_STATUS_BLOCKED_BY_ADMIN = 'BLOCKED_BY_ADMIN';
    public const USER_STATUS_BLOCKED_BY_CLIENT = 'BLOCKED_BY_CLIENT';
}
