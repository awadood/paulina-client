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
        $configValue = CoreConfigData::where('core_config_code', Constant::CONFIG_CURRENCY)
            ->where('client_id', $clientId)
            ->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_CURRENCY)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * @inheritDoc
     */
    public function getFiscalYearMonth(int $clientId): string
    {
        $configValue = CoreConfigData::where('core_config_code', Constant::CONFIG_FY_START_MONTH)
            ->where('client_id', $clientId)
            ->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_FY_START_MONTH)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * @inheritDoc
     */
    public function getMonthClosingDate(int $clientId): string
    {
        $configValue = CoreConfigData::where('core_config_code', Constant::CONFIG_MONTH_CLOSING_DATE)
            ->where('client_id', $clientId)
            ->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_MONTH_CLOSING_DATE)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * @inheritDoc
     */
    public function getTimeSlotLength(int $clientId): string
    {
        $configValue = CoreConfigData::where('core_config_code', Constant::CONFIG_TIME_SLOT_LENGTH)
            ->where('client_id', $clientId)
            ->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_TIME_SLOT_LENGTH)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * @inheritDoc
     */
    public function getTimeZone(int $clientId): string
    {
        $configValue = CoreConfigData::where('core_config_code', Constant::CONFIG_TIME_ZONE)
            ->where('client_id', $clientId)
            ->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_TIME_ZONE)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * @inheritDoc
     */
    public function getColorCode(int $clientId): string
    {
        $configValue = CoreConfigData::where('core_config_code', Constant::CONFIG_COLOR_CODE)
            ->where('client_id', $clientId)
            ->first();
        if (!$configValue) {
            return CoreConfig::where('code', Constant::CONFIG_COLOR_CODE)->first()->default_value;
        }
        return $configValue->config_value;
    }

    /**
     * @inheritDoc
     */
    public function updateCurrency(string $configValue, int $userId, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_CURRENCY, $configValue, $userId, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateFiscalYearMonth(string $configValue, int $userId, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_FY_START_MONTH, $configValue, $userId, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateMonthClosingDate(string $configValue, int $userId, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_MONTH_CLOSING_DATE, $configValue, $userId, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateTimeSlotLength(string $configValue, int $userId, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_TIME_SLOT_LENGTH, $configValue, $userId, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateTimeZone(string $configValue, int $userId, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_TIME_ZONE, $configValue, $userId, $clientId);
    }

    /**
     * @inheritDoc
     */
    public function updateColorCode(string $configValue, int $userId, int $clientId): void
    {
        $this->updateConfigValue(Constant::CONFIG_COLOR_CODE, $configValue, $userId, $clientId);
    }

    /**
     * It updates the config value for the given code.
     * @param string $configCode
     * @param string $configValue
     * @param int $userId
     * @param int $clientId
     */
    private function updateConfigValue(string $configCode, string $configValue, int $userId, int $clientId): void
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
