<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CoreConfig;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Illuminate\Http\JsonResponse;

/**
 * Class CoreConfigDataController
 * @package App\Http\Controllers
 * @author Abdul Wadood
 */
class CoreConfigDataController extends Controller
{
    private ICoreConfigDataRepository $repository;

    public function __construct(ICoreConfigDataRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json($this->repository->getCoreConfigData((int) session('client_id')));
    }

    /**
     * updates the currency code for the client.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCurrency(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::CURRENCY);

        $updatedValue = $this->repository->updateCurrency($data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the month of the fiscal year code for the client.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateFiscalYearMonth(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::FY_START_MONTH);

        $updatedValue = $this->repository->updateFiscalYearMonth($data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the date for closing the month.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateMonthClosingDate(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::MONTH_CLOSING_DATE);

        $updatedValue = $this->repository->updateMonthClosingDate($data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the time slot length for the agenda.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTimeSlotLength(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::TIME_SLOT_LENGTH);

        $updatedValue = $this->repository->updateTimeSlotLength($data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the time zone of the client.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTimeZone(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::TIME_ZONE);

        $updatedValue = $this->repository->updateTimeZone($data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the color code of the client.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateColorCode(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::COLOR_CODE);

        $updatedValue = $this->repository->updateColorCode($data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the deduction rate of credit card by the bank.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDeductionRateOfCreditCard(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::SPAN_RATE_CC);

        $updatedValue = $this->repository->updateCreditCardRate((string) $data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates the deduction rate of debit card by the bank.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDeductionRateOfDebitCard(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::SPAN_RATE_DC);

        $updatedValue = $this->repository->updateDebitCardRate((string) $data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates gst rate.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateGstRate(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::GST_RATE);

        $updatedValue = $this->repository->updateGstRate((string) $data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * updates vat rate.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateVatRate(): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::VAT_RATE);

        $updatedValue = $this->repository->updateVatRate((string) $data['config_value'], session('client_id'));

        return response()->json($updatedValue);
    }

    /**
     * provides with the data after applying all validations.
     *
     * @param string $configCode
     * @return array
     */
    private function validatedData(string $configCode): array
    {
        $rules = ['required', 'max:255'];
        switch ($configCode) {
            case CoreConfig::CURRENCY:
                $rules[] = 'string|max:3';
                break;
            case CoreConfig::FY_START_MONTH:
            case CoreConfig::MONTH_CLOSING_DATE:
                $rules[] = 'digits:2';
                break;
            case CoreConfig::TIME_SLOT_LENGTH:
                $rules[] = 'integer';
                $rules[] = 'in:' . implode(',', [5, 10, 15, 20, 25, 30]);
                break;
            case CoreConfig::TIME_ZONE:
                $rules[] = 'timezone';
                break;
            case CoreConfig::COLOR_CODE:
                $rules[] = 'regex:/^#([A-Fa-f0-9]{6})$/i';
                break;
            case CoreConfig::SPAN_RATE_CC:
            case CoreConfig::SPAN_RATE_DC:
            case CoreConfig::GST_RATE:
            case CoreConfig::VAT_RATE:
                $rules[] = 'numeric';
                break;
        }

        return request()->validate(['config_value' => $rules]);
    }
}
