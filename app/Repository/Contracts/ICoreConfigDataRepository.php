<?php

declare(strict_types=1);

namespace App\Repository\Contracts;

/**
 * Class ICoreConfigRepository
 * @package App\Repository\Contracts
 * @author Abdul Wadood
 */
interface ICoreConfigDataRepository
{
    /**
     * It fetches the all the core config data. If no data then the default
     * config values are returned.
     * @param int $clientId
     */
    public function getCoreConfigData(int $clientId): array;
    /**
     * It fetches the config value of the configuration CURRENCY if set by the
     * client otherwise returns the default value.
     * @param int $clientId
     */
    public function getCurrency(int $clientId): string;
    /**
     * It fetches the config value of the configuration FISCAL_YEAR_START_MONTH
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getFiscalYearMonth(int $clientId): int;
    /**
     * It fetches the config value of the configuration CONFIG_MONTH_CLOSING_DATE
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getMonthClosingDate(int $clientId): int;
    /**
     * It fetches the config value of the configuration CONFIG_TIME_SLOT_LENGTH
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getTimeSlotLength(int $clientId): int;
    /**
     * It fetches the config value of the configuration CONFIG_TIME_ZONE
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getTimeZone(int $clientId): string;
    /**
     * It fetches the config value of the configuration CONFIG_COLOR_CODE
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getColorCode(int $clientId): string;
    /**
     * It fetches the config value of the configuration CONFIG_SPAN_RATE_CC
     * if set by the client otherwise returns the default value. A span rate
     * is a deduction rate defined by the bank.
     * @param int $clientId
     */
    public function getCreditCardRate(int $clientId): float;
    /**
     * It fetches the config value of the configuration CONFIG_SPAN_RATE_DC
     * if set by the client otherwise returns the default value. A span rate
     * is a deduction rate defined by the bank.
     * @param int $clientId
     */
    public function getDebitCardRate(int $clientId): float;
    /**
     * It fetches the config value of the configuration CONFIG_GST_RATE
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getGstRate(int $clientId): float;
    /**
     * It fetches the config value of the configuration CONFIG_VAT_RATE
     * if set by the client otherwise returns the default value.
     * @param int $clientId
     */
    public function getVatRate(int $clientId): float;
    /**
     * It updates or creates the value for the configuration CURRENCY
     * @param string $configValue
     * @param int $clientId
     */
    public function updateCurrency(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration FISCAL_YEAR_START_MONTH
     * @param string $configValue
     * @param int $clientId
     */
    public function updateFiscalYearMonth(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_MONTH_CLOSING_DATE
     * @param string $configValue
     * @param int $clientId
     */
    public function updateMonthClosingDate(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_TIME_SLOT_LENGTH
     * @param string $configValue
     * @param int $userId
     * @param int $clientId
     */
    public function updateTimeSlotLength(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_TIME_ZONE
     * @param string $configValue
     * @param int $clientId
     */
    public function updateTimeZone(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_COLOR_CODE
     * @param string $configValue
     * @param int $clientId
     */
    public function updateColorCode(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_SPAN_RATE_CC
     * @param string $configValue
     * @param int $clientId
     */
    public function updateCreditCardRate(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_SPAN_RATE_DC
     * @param string $configValue
     * @param int $clientId
     */
    public function updateDebitCardRate(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_GST_RATE
     * @param string $configValue
     * @param int $clientId
     */
    public function updateGstRate(string $configValue, int $clientId): array;
    /**
     * It updates or creates the value for the configuration CONFIG_VAT_RATE
     * @param string $configValue
     * @param int $clientId
     */
    public function updateVatRate(string $configValue, int $clientId): array;
}
