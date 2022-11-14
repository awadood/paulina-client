<?php

declare(strict_types=1);

namespace Paulina\Schedule\Service;

use App\Models\WorkSchedule;
use App\Models\WorkScheduleSelector;
use App\Repository\Contracts\ICoreConfigDataRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Paulina\Schedule\Exceptions\InvalidWorkHoursException;
use Paulina\Schedule\Repository\Contracts\IWorkScheduleRepository;

/**
 * Class ScheduleService
 * @package Paulina\Schedule\Service
 * @author Abdul Wadood
 */
class ScheduleService
{
    private IWorkScheduleRepository $repository;

    private ICoreConfigDataRepository $configRepository;

    public function __construct(IWorkScheduleRepository $repository, ICoreConfigDataRepository $configRepository)
    {
        $this->repository = $repository;
        $this->configRepository = $configRepository;
    }

    /**
     * finds the schedule for a given date. If no schedule is found then returns default schedule
     *
     * @param string $formattedDate
     * @param int $clientId
     * @return \App\Model\WorkSchedule
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    public function findSchedule(string $formattedDate, int $clientId): WorkSchedule
    {
        $scheduleId = $this->repository->findScheduleId($clientId, $formattedDate);
        if (!$scheduleId) {
            throw new InvalidWorkHoursException(trans('validation.work_hours_not_set'));
        }

        return $this->repository->find($scheduleId);
    }

    /**
     * performs additional checks before saving a schedule along with the work hours.
     *
     * @param array $data
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Model
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    public function addNewSchedule(array $data, int $clientId): Model
    {
        if ($data['selector'] === WorkScheduleSelector::DEFAULT) {
            $criteria = collect($data)->filter(function ($value, $key) {
                return Str::startsWith($key, 'effective_');
            })->toArray();
            if ($this->repository->isWorkHourAlreadySet($clientId, WorkScheduleSelector::DEFAULT, $criteria)) {
                throw new InvalidWorkHoursException(trans('validation.work_hours_default'));
            }
        }

        if ($data['selector'] === WorkScheduleSelector::DAY) {
            $criteria = ['day_name' => $data['day_name']];
            if ($this->repository->isWorkHourAlreadySet($clientId, WorkScheduleSelector::DAY, $criteria)) {
                throw new InvalidWorkHoursException(trans('validation.work_hours_day_based'));
            }
        }

        $data['client_id'] = $clientId;
        if ($data['selector'] === WorkScheduleSelector::HOLIDAY) {
            return $this->repository->create($data);
        }

        $data['work_hours'] = $this->prepareWorkHours($data['work_hours']);

        return $this->repository->createSchedule($clientId, $data);
    }

    /**
     * updates the existing schedule along with the work hours.
     *
     * @param \App\Models\WorkSchedule $schedule
     * @param array $data
     * @param int $clientId
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    public function updateSchedule(WorkSchedule $schedule, array $data, int $clientId)
    {
        if ($schedule->selector === WorkScheduleSelector::DEFAULT && $schedule->selector !== $data['selector']) {
            throw new InvalidWorkHoursException(trans('validation.work_hours_default_change'));
        }

        $data['client_id'] = $clientId;
        $data['work_hours'] = $this->prepareWorkHours($data['work_hours']);

        $this->repository->updateSchedule($schedule, $data);
    }

    /**
     * finds the work schedule record and prepare the timeline as core config time slot length.
     *
     * @param int $clientId
     * @param string $date
     * @return \Illuminate\Support\Collection
     */
    public function timeline(int $clientId, string $date): Collection
    {
        $timeline = new Collection();
        $hours = $this->repository->timeline($clientId, $date);
        $length = $this->configRepository->getTimeSlotLength($clientId);

        foreach ($hours as $workHour) {
            /** @var \App\Models\WorkHour $workHour */
            $startTime = new Carbon($workHour->start_time);
            $endTime = (new Carbon($workHour->end_time))->addSecond()->toTimeString();
            while (($start = $startTime->toTimeString()) <= $endTime) {
                $timeline->add($start);
                $startTime->addMinute($length);
            }
        }
        return $timeline;
    }

    /**
     * performs additional checks if the given work hours are correct and
     * subtracts one second from the end time of each working shift.
     *
     * @param array $workHours
     * @return array
     * @throws \Paulina\Schedule\Exceptions\InvalidWorkHoursException
     */
    private function prepareWorkHours(array $workHours): array
    {
        for ($i = 0; $i < count($workHours); $i++) {
            //if the start time is greater than or equal to the end time
            if ($workHours[$i]['start_time'] >= $workHours[$i]['end_time']) {
                throw new InvalidWorkHoursException(trans('validation.work_hours'));
            }

            //subtract one second from the end time so 14:00:00 will become 13:59:59
            $workHours[$i]['end_time'] = (new Carbon($workHours[$i]['end_time']))->subSecond()->toTimeString();

            if ($i === 0) {
                continue;
            }

            //if the start time of a shift is earlier than the end time of previous shift
            if ($workHours[$i - 1]['end_time'] > $workHours[$i]['start_time']) {
                throw new InvalidWorkHoursException(trans('validation.work_hours_shift'));
            }
        }

        return $workHours;
    }
}
