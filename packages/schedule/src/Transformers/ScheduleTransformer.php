<?php
declare(strict_types=1);

namespace Paulina\Schedule\Transformers;

use App\Models\WorkSchedule;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;

/**
 * Class ScheduleTransformer
 * @package Paulina\Schedule\Transformers
 * @author Abdul Wadood
 */
class ScheduleTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\WorkSchedule $workSchedule
     * @return array
     */
    public function transform(WorkSchedule $workSchedule): array
    {
        $schedule = [
            'id' => $workSchedule->id,
            'title' => $workSchedule->title,
            'effective_from' => $workSchedule->effective_from,
            'effective_to' => $workSchedule->effective_till,
            'day_name' => $workSchedule->day_name,
            'active' => $workSchedule->active,
            'selector' => $workSchedule->selector,
        ];

        foreach ($workSchedule->workHours as $workHour) {
            $schedule['work_hours'][] = [
                'id' => $workHour->id,
                'start_time' => $workHour->start_time,
                'end_time' => (new Carbon($workHour->end_time))->addSecond()->toTimeString()
            ];
        }

        return $schedule;
    }
}
