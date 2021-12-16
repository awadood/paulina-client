<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CoreConfig;
use App\Repository\Contracts\ICoreConfigDataRepository;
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCurrency(Request $request): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::CURRENCY);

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
        $data = $this->validatedData(CoreConfig::FY_START_MONTH);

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
        $data = $this->validatedData(CoreConfig::MONTH_CLOSING_DATE);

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
        $data = $this->validatedData(CoreConfig::TIME_SLOT_LENGTH);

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
        $data = $this->validatedData(CoreConfig::TIME_ZONE);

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
        $data = $this->validatedData(CoreConfig::COLOR_CODE);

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
        $data = $this->validatedData(CoreConfig::SPAN_RATE_CC);

        $this->repository->updateCreditCardRate((string) $data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates the deduction rate of debit card by the bank
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDeductionRateOfDebitCard(Request $request): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::SPAN_RATE_DC);

        $this->repository->updateDebitCardRate((string) $data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates gst rate
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateGstRate(Request $request): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::GST_RATE);

        $this->repository->updateGstRate((string) $data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * updates vat rate
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateVatRate(Request $request): JsonResponse
    {
        $data = $this->validatedData(CoreConfig::VAT_RATE);

        $this->repository->updateVatRate((string) $data['config_value'], session('client_id'));

        return response()->json([], 204);
    }

    /**
     * provides with the data after applying all validations.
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
