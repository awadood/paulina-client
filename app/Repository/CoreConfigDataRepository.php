<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\CoreConfig;
use App\Models\CoreConfigData;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Illuminate\Support\Facades\DB;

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
    public function getCoreConfigData(int $clientId): array
    {
        $result = DB::select("
            select cc.code, cc.label, cc.default_value, ccd.config_value
            from core_config cc
            left join core_config_data ccd on cc.code = ccd.core_config_code and ccd.client_id = $clientId
        ");

        $coreConfigData = [];
        foreach ($result as $coreConfig) {
            $coreConfigData[$coreConfig->code] = $coreConfig->config_value ?? $coreConfig->default_value;
        }

        return $coreConfigData;
    }

    /**
     * @inheritDoc
     */
    public function getCurrency(int $clientId): string
    {
        return $this->getConfigValue($clientId, CoreConfig::CURRENCY);
    }

    /**
     * @inheritDoc
     */
    public function getFiscalYearMonth(int $clientId): int
    {
        return (int) $this->getConfigValue($clientId, CoreConfig::FY_START_MONTH);
    }

    /**
     * @inheritDoc
     */
    public function getMonthClosingDate(int $clientId): int
    {
        return (int) $this->getConfigValue($clientId, CoreConfig::MONTH_CLOSING_DATE);
    }

    /**
     * @inheritDoc
     */
    public function getTimeSlotLength(int $clientId): int
    {
        return (int) $this->getConfigValue($clientId, CoreConfig::TIME_SLOT_LENGTH);
    }

    /**
     * @inheritDoc
     */
    public function getTimeZone(int $clientId): string
    {
        return $this->getConfigValue($clientId, CoreConfig::TIME_ZONE);
    }

    /**
     * @inheritDoc
     */
    public function getColorCode(int $clientId): string
    {
        return $this->getConfigValue($clientId, CoreConfig::COLOR_CODE);
    }

    /**
     * @inheritDoc
     */
    public function getCreditCardRate(int $clientId): float
    {
        return (float) $this->getConfigValue($clientId, CoreConfig::SPAN_RATE_CC);
    }

    /**
     * @inheritDoc
     */
    public function getDebitCardRate(int $clientId): float
    {
        return (float) $this->getConfigValue($clientId, CoreConfig::SPAN_RATE_DC);
    }

    /**
     * @inheritDoc
     */
    public function getGstRate(int $clientId): float
    {
        return (float) $this->getConfigValue($clientId, CoreConfig::GST_RATE);
    }

    /**
     * @inheritDoc
     */
    public function getVatRate(int $clientId): float
    {
        return (float) $this->getConfigValue($clientId, CoreConfig::VAT_RATE);
    }

    /**
     * @inheritDoc
     */
    public function updateCurrency(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::CURRENCY, $configValue, $clientId);
        return [CoreConfig::CURRENCY => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateFiscalYearMonth(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::FY_START_MONTH, $configValue, $clientId);
        return [CoreConfig::FY_START_MONTH => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateMonthClosingDate(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::MONTH_CLOSING_DATE, $configValue, $clientId);
        return [CoreConfig::MONTH_CLOSING_DATE => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateTimeSlotLength(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::TIME_SLOT_LENGTH, $configValue, $clientId);
        return [CoreConfig::TIME_SLOT_LENGTH => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateTimeZone(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::TIME_ZONE, $configValue, $clientId);
        return [CoreConfig::TIME_ZONE => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateColorCode(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::COLOR_CODE, $configValue, $clientId);
        return [CoreConfig::COLOR_CODE => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateCreditCardRate(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::SPAN_RATE_CC, $configValue, $clientId);
        return [CoreConfig::SPAN_RATE_CC => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateDebitCardRate(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::SPAN_RATE_DC, $configValue, $clientId);
        return [CoreConfig::SPAN_RATE_DC => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateGstRate(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::GST_RATE, $configValue, $clientId);
        return [CoreConfig::GST_RATE => $configValue];
    }

    /**
     * @inheritDoc
     */
    public function updateVatRate(string $configValue, int $clientId): array
    {
        $this->updateConfigValue(CoreConfig::VAT_RATE, $configValue, $clientId);
        return [CoreConfig::VAT_RATE => $configValue];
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
            return CoreConfig::where('code', $configCode)->first()->default_value;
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
