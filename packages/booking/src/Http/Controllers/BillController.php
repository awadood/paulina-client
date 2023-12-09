<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Arr;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Paulina\Booking\Http\Requests\BillRequest;
use Paulina\Booking\Http\Requests\PromotionCalcRequest;
use Paulina\Booking\Http\Requests\RefundRequest;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Booking\Service\BillingService;
use Paulina\Booking\Service\CancelService;
use Paulina\Booking\Service\RefundService;
use Paulina\Booking\Transformers\BillTransformer;
use Paulina\Booking\Transformers\BookingTransformer;
use Paulina\Promotion\Service\PromotionService;

/**
 * Class BillController
 * @package Paulina\Booking\Http\Controllers
 * @author Abdul Wadood
 */
class BillController extends Controller
{
    private BillingService $billingService;
    private CancelService $cancelService;
    private RefundService $refundService;
    private PromotionService $promotionService;

    private IBillRepository $billRepository;

    public function __construct(
        BillingService $billingService,
        CancelService $cancelService,
        RefundService $refundService,
        PromotionService $promotionService,
        IBillRepository $billRepository
    ) {
        $this->billingService = $billingService;
        $this->cancelService = $cancelService;
        $this->refundService = $refundService;
        $this->promotionService = $promotionService;
        $this->billRepository = $billRepository;
    }

    /**
     * Display a listing of open bills
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexOpen(): JsonResponse
    {
        $bills = $this->billRepository->listBills((int)session('client_id'), false);
        return response()->json(
            fractal()->collection($bills)->transformWith(new BillTransformer)->toArray()
        );
    }

    /**
     * Display a listing of canceled bills
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexCanceled(): JsonResponse
    {
        $bills = $this->billRepository->listBills((int)session('client_id'), false, true);
        return response()->json(
            fractal()->collection($bills)->transformWith(new BillTransformer)->toArray()
        );
    }

    /**
     * Display a listing of recent bills
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexRecent(): JsonResponse
    {
        $bills = $this->billRepository->listBills((int)session('client_id'), true);
        return response()->json(
            fractal()->collection($bills)->transformWith(new BillTransformer)->toArray()
        );
    }

    /**
     * Creates bill for a customer.
     *
     * @param \Paulina\Booking\Http\Requests\BillRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(BillRequest $request): JsonResponse
    {
        $bill = $this->billingService->createBill((int) session('client_id'), auth()->user(), $request->validated());

        return response()->json($bill/*fractal($bill, new BillTransformer)->toArray()*/, 201);
    }

    /**
     * Refunds a booking or a product.
     *
     * @param \Paulina\Booking\Http\Requests\RefundRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function refund(RefundRequest $request): JsonResponse
    {
        $bill = $this->billingService->refund((int) session('client_id'), auth()->user(), $request->validated());

        return response()->json($bill/*fractal($bill, new BillTransformer)->toArray()*/, 201);
    }

    /**
     * Display all the bookings which are due to be billed. If the date is not
     * given then today's date is chosen.
     *
     * @param string $agendaDate
     * @param int $customerId
     * @return \Illuminate\Http\JsonResponse
     */
    public function showBillableBookings(string $agendaDate, int $customerId): JsonResponse
    {
        $bookings = $this->billRepository->listBillableBookings((int) session('client_id'), $agendaDate, $customerId);

        return response()->json(fractal()->collection($bookings)->transformWith(new BookingTransformer)->toArray());
    }

    /**
     * Calculates the promotion amount that is deducted from the subtotal of 
     * the bill. The calculation is based on the sold items and promotions applied.
     *
     * @param string $agendaDate
     * @param int $customerId
     * @return \Illuminate\Http\JsonResponse
     */
    public function calculatePromotionAmount(PromotionCalcRequest $request): JsonResponse
    {
        $data = $request->validated();

        $productIds = collect($data['products'])->pluck('product_id')->toArray();
        $quantities = collect($data['products'])->mapWithKeys(function (array $item, int $key) {
            return [$item['product_id'] => $item['quantity']];
        })->toArray();

        $appliedPromotions = $this->promotionService->calculatePromotionAmount(
            (int) session('client_id'),
            $data['customer_id'],
            Carbon::createFromFormat('Y-m-d', $data['billing_date']),
            $data['services'],
            $productIds,
            $quantities,
            $data['promotions']
        );

        return response()->json(Arr::except($appliedPromotions, 'models'));
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Bill $bill
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Bill $bill): JsonResponse
    {
        return response()->json(fractal()->item($bill)->transformWith(new BillTransformer)->toArray());
    }

    /**
     * It cancels the bill and reverse the account transactions
     *
     * @param \App\Models\Bill $bill
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancelBill(Bill $bill): JsonResponse
    {
        $data = request()->validate(['reason' => ['required', 'string', 'max:255']]);

        $this->cancelService->cancelBill(auth()->user(), $bill, $data['reason']);

        return response()->json(fractal()->item($bill)->transformWith(new BillTransformer)->toArray());
    }
}
