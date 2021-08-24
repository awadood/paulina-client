<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateUtilFunctions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->down();

        $this->latestOneHundredTransactions();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //DB::unprepared('drop function if exists check_if_tx_belongs_to_closed_month');
    }

    private function latestOneHundredTransactions()
    {
        //$procedure = "
        //";

        //DB::unprepared($procedure);
    }
}
