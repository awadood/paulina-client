<?php
declare(strict_types=1);

namespace App\Repository;

use App\Models\CoreConfig;
use App\Models\CoreConfigData;
use App\Repository\Contracts\ICoreConfigDataRepository;
use App\Util\Constant;

/**
 * Class CoreConfigDataRepository
 * @package App\Repository
 * @author Abdul Wadood
 */
class CoreConfigDataRepository implements ICoreConfigDataRepository
{
    /**
     * @inheritDoc
     */
    public function getCurrency(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_CURRENCY);
    }

    /**
     * @inheritDoc
     */
    public function getFiscalYearMonth(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_FY_START_MONTH);
    }

    /**
     * @inheritDoc
     */
    public function getMonthClosingDate(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_MONTH_CLOSING_DATE);
    }

    /**
     * @inheritDoc
     */
    public function getTimeSlotLength(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_TIME_SLOT_LENGTH);
    }

    /**
     * @inheritDoc
     */
    public function getTimeZone(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_TIME_ZONE);
    }

    /**
     * @inheritDoc
     */
    public function getColorCode(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_COLOR_CODE);
    }

    /**
     * @inheritDoc
     */
    public function getCreditCardRate(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_SPAN_RATE_CC);
    }

    /**
     * @inheritDoc
     */
    public function getDebitCardRate(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_SPAN_RATE_DC);
    }

    /**
     * @inheritDoc
     */
    public function getGstRate(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_GST_RATE);
    }

    /**
     * @inheritDoc
     */
    public function getVatRate(int $clientId): string
    {
        return $this->getConfigValue($clientId, Constant::CONFIG_VAT_RATE);
    }

    /**
     * @inheritDoc
     */
    public function updateCurrency(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_CURRENCY, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateFiscalYearMonth(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_FY_START_MONTH, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateMonthClosingDate(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_MONTH_CLOSING_DATE, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateTimeSlotLength(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_TIME_SLOT_LENGTH, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateTimeZone(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_TIME_ZONE, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateColorCode(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_COLOR_CODE, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateCreditCardRate(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_SPAN_RATE_CC, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateDebitCardRate(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_SPAN_RATE_DC, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateGstRate(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_GST_RATE, $configValue, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateVatRate(string $configValue, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_VAT_RATE, $configValue, $clientId);
    }

    /**
     * It fetches the value of the given config code from the database. if not
     * set by the client then returns the default value.
     *
     * @param int $clientId
     * @param string $configCode
     * @return string
     */
    private function getConfigValue(int $clientId, string $configCode): string
    {
        $configValue = CoreConfigData::where('core_config_code', $configCode)->where('client_id', $clientId)->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_COLOR_CODE)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * It updates the config value for the given code.
     * @param string $configCode
     * @param string $configValue
     * @param int $userId
     * @param int $clientId
     */
    private function updateConfigValue(string $configCode, string $configValue, int $clientId): void
    {
        $config = CoreConfigData::where('core_config_code', $configCode)->where('client_id', $clientId)->first();

        if ($config) {
            $config->update(['config_value' => $configValue]);
            return;
        }

        CoreConfigData::create([
            'config_value' => $configValue,
            'core_config_code' => $configCode,
            'client_id' => $clientId,
        ]);
    }
}
