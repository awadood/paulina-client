<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Creates all the utility functions
 * 
 * @author Abdul Wadood <abdul.wadood@paulina.care>
 * @since 14th August 2021
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->down();

        $this->createFindSchedule();
        $this->latestOneHundredTransactions();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('drop function if exists find_schedule;');
        //DB::unprepared('drop function if exists check_if_tx_belongs_to_closed_month');
    }

    private function createFindSchedule()
    {
        $findSchedule = "
            CREATE OR REPLACE FUNCTION find_schedule(clientId bigint, today date) RETURNS bigint LANGUAGE plpgsql AS
            $$
            DECLARE scheduleId bigint := null;
            BEGIN
                select ws.id from work_schedules ws into scheduleId
                where client_id = clientId
                    and ws.selector = 'HOLIDAY'
                    and today between ws.effective_from and ws.effective_to
                    and ws.active = true
                limit 1;

                if scheduleId is not null then return scheduleId; end if;

                select ws.id from work_schedules ws into scheduleId
                where client_id = clientId
                    and ws.selector = 'DATE'
                    and today between ws.effective_from and ws.effective_to
                    and ws.active = true
                limit 1;

                if scheduleId is not null then return scheduleId; end if;

                select ws.id from work_schedules ws into scheduleId
                where client_id = clientId
                    and ws.selector = 'DAY'
                    and trim(to_char(today, 'Day')) = ws.day_name
                    and ws.active = true
                limit 1;

                if scheduleId is not null then return scheduleId; end if;

                select ws.id from work_schedules ws into scheduleId
                where client_id = clientId and ws.selector = 'DEFAULT';

                if scheduleId is null then
                    raise 'The default working hours are not set.';
                end if;

                return scheduleId;
            END;
            $$;
        ";

        DB::unprepared($findSchedule);
    }

    private function latestOneHundredTransactions()
    {
        //$procedure = "
        //";

        //DB::unprepared($procedure);
    }
};
