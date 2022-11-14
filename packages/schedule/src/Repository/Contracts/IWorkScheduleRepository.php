<?php

declare(strict_types=1);

namespace Paulina\Schedule\Repository\Contracts;

use App\Models\WorkSchedule;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IWorkScheduleRepository
 * @package Paulina\Schedule\Repository\Contracts
 * @author Abdul Wadood
 */
interface IWorkScheduleRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * finds the work schedule record and prepare the timeline as core config time slot length.
     *
     * @param string $date
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function timeline(int $clientId, string $date): Collection;

    /**
     * creates work schedule along with the work hours.
     *
     * @param int $clientId
     * @param array $data
     * @return \App\Models\WorkSchedule
     */
    public function createSchedule(int $clientId, array $data): WorkSchedule;

    /**
     * work hours are always deleted first and inserted new ones. so adding
     * new work hours or updating work hours requires schedule objects to be
     * updated.
     *
     * @param WorkSchedule $schedule
     * @param array $data
     */
    public function updateSchedule(WorkSchedule $schedule, array $data): void;

    /**
     * check if the standard working hours for the client are already set.
     * 
     * @param int $clientId
     * @param string $selector
     * @param array $criteria
     * @return bool
     */
    public function isWorkHourAlreadySet(int $clientId, string $selector, array $criteria): bool;

    /**
     * invokes the find_schedule function to find the schedule id for the given date
     * 
     * @param int $clientId
     * @param string $date
     * @return int
     */
    public function findScheduleId(int $clientId, string $date): ?int;
}
