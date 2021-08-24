<?php
declare(strict_types=1);

namespace Paulina\Schedule\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Rules\LetterSpaceNumRule;
use App\Models\WorkHour;
use App\Models\WorkSchedule;
use App\Util\Constant;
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
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    public function store(ScheduleRequest $request): JsonResponse
    {
        $workSchedule = $this->scheduleService->addNewSchedule($request->all(), (int)session('client_id'));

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
        $this->scheduleService->updateSchedule($schedule, $request->all(), (int)session('client_id'));

        $schedule = fractal()->item($schedule)->transformWith(new ScheduleTransformer())->toArray();
        return response()->json($schedule);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\WorkSchedule $schedule
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroySchedule(WorkSchedule $schedule): JsonResponse
    {
        $schedule->delete();

        return response()->json([], 204);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\WorkHour $workHour
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroyWorkHour(WorkHour $workHour): JsonResponse
    {
        parent::isIllegalAttempt([$workHour->workSchedule]);

        $workHour->delete();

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
