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

        $this->createSelectors();

        WorkSchedule::create([
            'title' => 'Special Days',
            'effective_from' => '2021-01-10',
            'effective_to' => '2021-01-18',
            'day_name' => null,
            'active' => true,
            'selector' => WorkScheduleSelector::DATE,
            'client_id' => 1,
        ]);
        WorkSchedule::create([
            'title' => 'Tuesday Working Hours',
            'effective_from' => null,
            'effective_to' => null,
            'day_name' => Constant::TUESDAY,
            'active' => true,
            'selector' => WorkScheduleSelector::DAY,
            'client_id' => 1,
        ]);
        WorkSchedule::create([
            'title' => 'Standard Working Hours',
            'effective_from' => null,
            'effective_to' => null,
            'day_name' => null,
            'active' => true,
            'selector' => 'DEFAULT',
            'client_id' => 1,
        ]);
        WorkSchedule::create([
            'title' => 'National Holidays',
            'effective_from' => '2021-01-01',
            'effective_to' => '2021-01-15',
            'day_name' => null,
            'active' => true,
            'selector' => WorkScheduleSelector::HOLIDAY,
            'client_id' => 1,
        ]);
        WorkSchedule::create([
            'title' => 'Thursday Working Hours',
            'effective_from' => null,
            'effective_to' => null,
            'day_name' => Constant::THURSDAY,
            'active' => true,
            'selector' => WorkScheduleSelector::DAY,
            'client_id' => 1,
        ]);
        WorkSchedule::create([
            'title' => 'Easter Days',
            'effective_from' => '2021-01-20',
            'effective_to' => '2021-01-20',
            'day_name' => null,
            'active' => true,
            'selector' => WorkScheduleSelector::DATE,
            'client_id' => 1,
        ]);
        WorkHour::create(['work_schedule_id' => 1, 'start_time' => '08:00:00', 'end_time' => '13:59:59']);
        WorkHour::create(['work_schedule_id' => 1, 'start_time' => '16:00:00', 'end_time' => '20:00:00']);
        WorkHour::create(['work_schedule_id' => 2, 'start_time' => '08:00:00', 'end_time' => '16:59:59']);
        WorkHour::create(['work_schedule_id' => 3, 'start_time' => '08:00:00', 'end_time' => '17:59:59']);
        WorkHour::create(['work_schedule_id' => 4, 'start_time' => '08:00:00', 'end_time' => '18:59:59']);
        WorkHour::create(['work_schedule_id' => 5, 'start_time' => '08:00:00', 'end_time' => '19:59:59']);
        WorkHour::create(['work_schedule_id' => 6, 'start_time' => '08:00:00', 'end_time' => '20:59:59']);
    }

    private function createSelectors(): void
    {
        WorkScheduleSelector::create([
            'code' => WorkScheduleSelector::HOLIDAY,
            'name' => 'Holiday',
            'description' => 'the working hours will be applied to the selected day of every week.',
            'priority' => '1',
        ]);
        WorkScheduleSelector::create([
            'code' => WorkScheduleSelector::DATE,
            'name' => 'Date Based Hours',
            'description' => 'the working hours will be applied to the given dates range',
            'priority' => '2',
        ]);
        WorkScheduleSelector::create([
            'code' => WorkScheduleSelector::DAY,
            'name' => 'Day Based Hours',
            'description' => 'the working hours will be applied to the selected day of every week.',
            'priority' => '3',
        ]);
        WorkScheduleSelector::create([
            'code' => WorkScheduleSelector::DEFAULT,
            'name' => 'Standard Work Hours',
            'description' => 'The default working hours if no criteria matched.',
            'priority' => '4',
        ]);
    }
}
