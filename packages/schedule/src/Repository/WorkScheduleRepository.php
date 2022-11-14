<?php

declare(strict_types=1);

namespace Paulina\Schedule\Repository;

use App\Models\WorkHour;
use App\Models\WorkSchedule;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Paulina\Schedule\Repository\Contracts\IWorkScheduleRepository;

/**
 * Class WorkScheduleRepository
 * @package Paulina\Schedule\Repository
 * @author Abdul Wadood
 */
class WorkScheduleRepository extends BaseRepository implements IWorkScheduleRepository
{
    protected string $model = WorkSchedule::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return WorkSchedule::with('workHours')->select('work_schedules.*')
            ->join('work_schedule_selectors', 'work_schedules.selector', '=', 'work_schedule_selectors.code')
            ->where('work_schedules.client_id', $clientId)
            ->orderBy('work_schedules.active', 'desc')
            ->orderBy('work_schedule_selectors.priority')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function timeline(int $clientId, string $date): Collection
    {
        return WorkHour::whereRaw("work_schedule_id = find_schedule($clientId, '$date')")->get();
    }

    /**
     * @inheritDoc
     */
    public function updateSchedule(WorkSchedule $schedule, array $data): void
    {
        DB::beginTransaction();
        $schedule->update($data);

        if ($data['work_hours']) {
            $schedule->workHours()->delete();
            $schedule->workHours()->createMany($data['work_hours']);
        }
        DB::commit();
    }

    /**
     * @inheritDoc
     */
    public function createSchedule(int $clientId, array $data): WorkSchedule
    {
        DB::beginTransaction();
        $data['active'] = true;
        $workSchedule = WorkSchedule::create($data);
        $workSchedule->workHours()->createMany($data['work_hours']);
        DB::commit();

        return $workSchedule;
    }

    /**
     * @inheritDoc
     */
    public function isWorkHourAlreadySet(int $clientId, string $selector, array $criteria): bool
    {
        $builder = WorkSchedule::where('client_id', $clientId)->where('selector', $selector);
        foreach ($criteria as $column => $value) {
            $builder->where($column, $value);
        }
        return $builder->count() > 0;
    }

    /**
     * @inheritDoc
     */
    public function findScheduleId(int $clientId, string $date): ?int
    {
        $schedule = DB::select("select find_schedule($clientId, '$date') AS id");
        if (is_array($schedule) && $schedule[0]?->id) {
            return $schedule[0]?->id;
        }

        return null;
    }
}
