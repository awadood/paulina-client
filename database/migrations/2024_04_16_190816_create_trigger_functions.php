<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Creates all the triggers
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

        $this->checkIfClosedMonth();
        $this->createTriggersOnAccountsJournal();
        $this->createTriggersOnProductStockItems();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('drop trigger if exists tr_journals_bu on journals');
        DB::unprepared('drop trigger if exists tr_journals_bi on journals');
        DB::unprepared('drop trigger if exists tr_journals_bd on journals');
        DB::unprepared('drop function if exists check_if_tx_belongs_to_closed_month');

        DB::unprepared('drop trigger if exists tr_product_stock_items_ai on product_stock_items');
        DB::unprepared('drop function if exists update_stock_item_status');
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

    private function createTriggersOnAccountsJournal()
    {
        $beforeDelete = '
            CREATE TRIGGER tr_journals_bd BEFORE DELETE ON public.journals
            FOR EACH ROW EXECUTE PROCEDURE public.check_if_tx_belongs_to_closed_month();
        ';
        $beforeInsert = '
            CREATE TRIGGER tr_journals_bi BEFORE INSERT ON public.journals
            FOR EACH ROW EXECUTE PROCEDURE public.check_if_tx_belongs_to_closed_month();
        ';
        $beforeUpdate = '
            CREATE TRIGGER tr_journals_bu BEFORE UPDATE ON public.journals
            FOR EACH ROW EXECUTE PROCEDURE public.check_if_tx_belongs_to_closed_month();
        ';

        DB::unprepared($beforeDelete);
        DB::unprepared($beforeInsert);
        DB::unprepared($beforeUpdate);
    }

    private function createTriggersOnProductStockItems()
    {
        $afterInsert = '
            CREATE TRIGGER tr_product_stock_items_ai AFTER INSERT ON public.product_stock_items
            FOR EACH ROW EXECUTE PROCEDURE public.update_stock_item_status();
        ';
        $triggerFunction = '
            CREATE OR REPLACE FUNCTION public.update_stock_item_status() RETURNS trigger
                LANGUAGE plpgsql
                AS $$

                declare inStock boolean;
                declare lowStock boolean;
                begin
					inStock := true;
					lowStock := new.quantity <= new.notify_stock_quantity;

					insert into product_stock_item_statuses (
						in_stock, low_stock, cost_price, retail_price, sales_commission, notes,
						quantity, notify_stock_quantity, product_id, product_stock_id
					) values (
						new.quantity > 0,
						new.notify_stock_quantity >= new.quantity,
						new.cost_price, new.retail_price, new.sales_commission, new.notes,
						new.quantity, new.notify_stock_quantity, new.product_id, new.product_stock_id
					) on conflict (product_id, product_stock_id)
					do update set
						in_stock = 0 < product_stock_item_statuses.quantity + new.quantity,
						low_stock = product_stock_item_statuses.notify_stock_quantity >= product_stock_item_statuses.quantity + new.quantity,
						cost_price = new.cost_price,
						retail_price = new.retail_price,
						sales_commission = new.sales_commission,
						notes = new.notes,
						quantity = product_stock_item_statuses.quantity + new.quantity,
						notify_stock_quantity = new.notify_stock_quantity
					;

					return new;
                end;
            $$;
        ';

        DB::unprepared($triggerFunction);
        DB::unprepared($afterInsert);
    }
};
