<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTriggerFunctions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->down();

        $this->checkIfClosedMonth();

        $this->createTriggersOnAccountsCashbook();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('drop trigger if exists tr_account_cashbooks_bu on account_cashbooks');
        DB::unprepared('drop trigger if exists tr_account_cashbooks_bi on account_cashbooks');
        DB::unprepared('drop trigger if exists tr_account_cashbooks_bd on account_cashbooks');
        DB::unprepared('drop function if exists check_if_tx_belongs_to_closed_month');
    }

    private function checkIfClosedMonth()
    {
        $triggerFunction = "
            CREATE FUNCTION public.check_if_tx_belongs_to_closed_month() RETURNS trigger
                LANGUAGE plpgsql
                AS $$

                declare lastClosedMonth integer;
                declare errorMsg varchar;

                begin
                    --errorMsg := 'Transaction date belongs to closed month. You cannot modify it.';
                    select coalesce(max(year_month), 0) into lastClosedMonth from closed_months;
                    if lastClosedMonth >= to_char(new.tx_date, 'yyyymm')::integer then
                        raise exception 'Closed Month --> %', new.tx_date
                            using message = 'Transaction date belongs to a closed month. Cannot modify!';
                    end if;
                    if TG_OP = 'DELETE' then
                        return old;
                    else
                        return new;
                    end if;
                end;
            $$;
        ";

        DB::unprepared($triggerFunction);
    }

    private function createTriggersOnAccountsCashbook()
    {
        $beforeDelete = '
            CREATE TRIGGER tr_account_cashbooks_bd BEFORE DELETE ON public.account_cashbooks
            FOR EACH ROW EXECUTE PROCEDURE public.check_if_tx_belongs_to_closed_month();
        ';
        $beforeInsert = '
            CREATE TRIGGER tr_account_cashbooks_bi BEFORE INSERT ON public.account_cashbooks
            FOR EACH ROW EXECUTE PROCEDURE public.check_if_tx_belongs_to_closed_month();
        ';
        $beforeUpdate = '
            CREATE TRIGGER tr_account_cashbooks_bu BEFORE UPDATE ON public.account_cashbooks
            FOR EACH ROW EXECUTE PROCEDURE public.check_if_tx_belongs_to_closed_month();
        ';

        DB::unprepared($beforeDelete);
        DB::unprepared($beforeInsert);
        DB::unprepared($beforeUpdate);
    }
}
