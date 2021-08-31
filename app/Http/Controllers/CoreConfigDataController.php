<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Repository\Contracts\ICoreConfigDataRepository;
use App\Util\Constant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
     * updates the currency code for the client.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCurrency(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_CURRENCY);

        $this->repository->updateCurrency($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the month of the fiscal year code for the client.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateFiscalYearMonth(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_FY_START_MONTH);

        $this->repository->updateFiscalYearMonth($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the date for closing the month.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateMonthClosingDate(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_MONTH_CLOSING_DATE);

        $this->repository->updateMonthClosingDate($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the date for closing the month.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTimeSlotLength(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_TIME_SLOT_LENGTH);

        $this->repository->updateTimeSlotLength($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the time zone of the client
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTimeZone(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_TIME_ZONE);

        $this->repository->updateTimeZone($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the color code of the client
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateColorCode(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_COLOR_CODE);

        $this->repository->updateColorCode($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the deduction rate of credit card by the bank
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDeductionRateOfCreditCard(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_SPAN_RATE_CC);

        $this->repository->updateCreditCardRate($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the deduction rate of debit card by the bank
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDeductionRateOfDebitCard(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_SPAN_RATE_DC);

        $this->repository->updateDebitCardRate($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates gst rate
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateGstRate(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_GST_RATE);

        $this->repository->updateGstRate($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates vat rate
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateVatRate(Request $request): JsonResponse
    {
        $data = $this->validatedData(Constant::CONFIG_VAT_RATE);

        $this->repository->updateVatRate($data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
     * @param string $configCode
     * @return array
     */
    private function validatedData(string $configCode): array
    {
        $rules = ['required', 'string', 'max:255'];
        switch ($configCode) {
            case Constant::CONFIG_CURRENCY:
                $rules[] = 'max:3';
                break;
            case Constant::CONFIG_FY_START_MONTH:
            case Constant::CONFIG_MONTH_CLOSING_DATE:
                $rules[] = 'digits:2';
                break;
            case Constant::CONFIG_TIME_SLOT_LENGTH:
                $rules[] = 'integer';
                $rules[] = 'in:' . implode(',', [5, 10, 15, 20, 25, 30]);
                break;
            case Constant::CONFIG_TIME_ZONE:
                $rules[] = 'timezone';
                break;
            case Constant::CONFIG_SPAN_RATE_CC:
            case Constant::CONFIG_SPAN_RATE_DC:
                $rules[] = 'numeric';
                break;
        }

        return request()->validate(['config_value' => $rules]);
    }
}
