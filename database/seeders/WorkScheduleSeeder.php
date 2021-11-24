<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\WorkHour;
use App\Models\WorkSchedule;
use App\Models\WorkScheduleSelector;
use App\Util\Constant;
use Illuminate\Database\Seeder;

/**
 * Class WorkScheduleSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class WorkScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        WorkHour::truncate();
        WorkSchedule::truncate();
        WorkScheduleSelector::truncate();

        WorkScheduleSelector::insert($this->selectors());

        if (env('APP_ENV') !== 'production') {
            WorkSchedule::insert($this->schedules());
            WorkHour::insert($this->workHours());
        }
    }

    /**
     * @return array
     */
    private function selectors(): array
    {
        return [
            [
                'code' => WorkScheduleSelector::HOLIDAY,
                'name' => 'Holiday',
                'description' => 'It represents the day off. No working hours.',
                'priority' => '1',
            ], [
                'code' => WorkScheduleSelector::DATE,
                'name' => 'Date Based Working Hours',
                'description' => 'The working hours will be applied to the given dates range',
                'priority' => '2',
            ],
            [
                'code' => WorkScheduleSelector::DAY,
                'name' => 'Day Based Working Hours',
                'description' => 'The working hours will be applied to the selected day of every week.',
                'priority' => '3',
            ],
            [
                'code' => WorkScheduleSelector::DEFAULT,
                'name' => 'Standard Work Hours',
                'description' => 'The default working hours if no criteria matched.',
                'priority' => '4',
            ],
        ];
    }

    /**
     * @return array
     */
    private function schedules(): array
    {
        return [
            [
                'title' => 'Special Days',
                'effective_from' => '2021-01-10',
                'effective_to' => '2021-01-18',
                'day_name' => null,
                'active' => true,
                'selector' => WorkScheduleSelector::DATE,
                'client_id' => 1,
            ],
            [
                'title' => 'Tuesday Working Hours',
                'effective_from' => null,
                'effective_to' => null,
                'day_name' => Constant::TUESDAY,
                'active' => true,
                'selector' => WorkScheduleSelector::DAY,
                'client_id' => 1,
            ],
            [
                'title' => 'Standard Working Hours',
                'effective_from' => null,
                'effective_to' => null,
                'day_name' => null,
                'active' => true,
                'selector' => 'DEFAULT',
                'client_id' => 1,
            ],
            [
                'title' => 'National Holidays',
                'effective_from' => '2021-01-01',
                'effective_to' => '2021-01-15',
                'day_name' => null,
                'active' => true,
                'selector' => WorkScheduleSelector::HOLIDAY,
                'client_id' => 1,
            ],
            [
                'title' => 'Thursday Working Hours',
                'effective_from' => null,
                'effective_to' => null,
                'day_name' => Constant::THURSDAY,
                'active' => true,
                'selector' => WorkScheduleSelector::DAY,
                'client_id' => 1,
            ],
            [
                'title' => 'Easter Days',
                'effective_from' => '2021-01-20',
                'effective_to' => '2021-01-20',
                'day_name' => null,
                'active' => true,
                'selector' => WorkScheduleSelector::DATE,
                'client_id' => 1,
            ],
        ];
    }

    /**
     * @return array
     */
    private function workHours(): array
    {
        return [
            ['work_schedule_id' => 1, 'start_time' => '08:00:00', 'end_time' => '13:59:59'],
            ['work_schedule_id' => 1, 'start_time' => '16:00:00', 'end_time' => '20:00:00'],
            ['work_schedule_id' => 2, 'start_time' => '08:00:00', 'end_time' => '16:59:59'],
            ['work_schedule_id' => 3, 'start_time' => '08:00:00', 'end_time' => '17:59:59'],
            ['work_schedule_id' => 4, 'start_time' => '08:00:00', 'end_time' => '18:59:59'],
            ['work_schedule_id' => 5, 'start_time' => '08:00:00', 'end_time' => '19:59:59'],
            ['work_schedule_id' => 6, 'start_time' => '08:00:00', 'end_time' => '20:59:59'],
        ];
    }
}
