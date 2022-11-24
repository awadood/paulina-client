<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Booking\Transformers\BillablesTransformer;

/**
 * Class BillController
 * @package Paulina\Booking\Http\Controllers
 * @author Abdul Wadood
 */
class BillController extends Controller
{
    private IBillRepository $repository;

    public function __construct(IBillRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Generates bill for the given booking.
     *
     * @param \Paulina\Booking\Http\Requests\BillRequest $request
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    // public function createBill(BillRequest $request, Booking $booking): JsonResponse
    // {
    //     $this->repository->createBill((int) session('client_id'), auth()->user(), $booking, $request->all());

    //     return response()->json([], 201);
    // }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Paulina\Booking\Http\Requests\BookingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    // public function store(BookingRequest $request): JsonResponse
    // {
    //     return response()->json([], 201);
    // }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    // public function show(Booking $booking): JsonResponse
    // {
    //     return response()->json($booking);
    // }

    /**
     * Display all the bookings which are due to be billed. If the date is not
     * given then today's date is chosen.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function showBillables(): JsonResponse
    {
        $tz = request()->session()->get('config')['TIME_ZONE'] ?? config('app.timezone');
        $today = (new Carbon())->timezone($tz)->toDateString();
        $rule = ['agenda_date' => 'date_format:Y-m-d'];
        $date = request('agenda_date') ? request()->validate($rule) : ['agenda_date' => $today];

        $bookings = $this->repository->listBillableBookings((int) session('client_id'), $date['agenda_date']);

        return response()->json(fractal()->item($bookings)->transformWith(new BillablesTransformer())->toArray());
    }

    /**
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    // public function update(Booking $booking): JsonResponse
    // {
    //     $data = $this->validatedData();

    //     $this->repository->update($booking, $data);

    //     return response()->json([], 204);
    // }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    // public function destroy(Booking $booking): JsonResponse
    // {
    //     $this->repository->destroy($booking->id);

    //     return response()->json([], 204);
    // }
}
