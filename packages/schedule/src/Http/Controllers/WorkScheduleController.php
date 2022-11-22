<?php

declare(strict_types=1);

namespace Paulina\Schedule\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Paulina\Schedule\Http\Requests\ScheduleRequest;
use Paulina\Schedule\Repository\Contracts\IWorkScheduleRepository;
use Paulina\Schedule\Service\ScheduleService;
use Paulina\Schedule\Transformers\ScheduleTransformer;

/**
 * Class \App\Models\ScheduleController
 * @package Paulina\Schedule\Http\Controllers
 * @author Abdul Wadood
 */
class WorkScheduleController extends Controller
{
    private ScheduleService $scheduleService;
    private IWorkScheduleRepository $repository;

    public function __construct(IWorkScheduleRepository $repository, ScheduleService $scheduleService)
    {
        $this->repository = $repository;
        $this->scheduleService = $scheduleService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $schedules = $this->repository->list((int) session('client_id'));
        $schedules = fractal()->collection($schedules)->transformWith(new ScheduleTransformer())->toArray();
        return response()->json($schedules);
    }

    /**
     * finds the working schedule for the given date, if date is not given, then, returns today's schedule.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function findScheduleByDate(): JsonResponse
    {
        $tz = request()->session()->get('config')['TIME_ZONE'] || config('app.timezone');
        $today = (new Carbon())->timezone($tz)->toDateString();
        $rule = ['agenda_date' => 'date_format:Y-m-d'];
        $date = request('agenda_date') ? request()->validate($rule) : ['agenda_date' => $today];

        $schedule = $this->scheduleService->findSchedule($date['agenda_date'], (int) session('client_id'));

        return response()->json(fractal()->item($schedule)->transformWith(new ScheduleTransformer())->toArray());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    public function store(ScheduleRequest $request): JsonResponse
    {
        $workSchedule = $this->scheduleService->addNewSchedule($request->validated(), (int)session('client_id'));

        $schedule = fractal()->item($workSchedule)->transformWith(new ScheduleTransformer())->toArray();
        return response()->json($schedule, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\WorkSchedule $schedule
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(WorkSchedule $schedule): JsonResponse
    {
        $schedule = fractal()->item($schedule)->transformWith(new ScheduleTransformer())->toArray();
        return response()->json($schedule);
    }

    /**
     *
     * @param \Paulina\Schedule\Http\Requests\ScheduleRequest $request
     * @param \App\Models\WorkSchedule $schedule
     * @return \Illuminate\Http\JsonResponse
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    public function update(ScheduleRequest $request, WorkSchedule $schedule): JsonResponse
    {
        $this->scheduleService->updateSchedule($schedule, $request->validated(), (int)session('client_id'));

        $schedule = fractal()->item($schedule)->transformWith(new ScheduleTransformer())->toArray();
        return response()->json($schedule);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\WorkSchedule $schedule
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroySchedule(WorkSchedule $schedule): JsonResponse
    {
        parent::isIllegalAttempt([$schedule]);

        $schedule->delete();

        return response()->json([], 204);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function timeline(): JsonResponse
    {
        $data = request()->validate(['agenda_date' => ['required', 'date_format:Y-m-d']]);
        $timeline = $this->scheduleService->timeline((int) session('client_id'), $data['agenda_date']);
        return response()->json($timeline);
    }
}
