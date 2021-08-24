<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * creates all the funtions.
 * @author Abdul Wadood
 */
class CreateAccountsFunctions extends Migration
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

        $this->createLedger();
        $this->createLedgerByAccountHead();
        $this->createLedgerByDiscount();
        $this->createLedgerByEmployee();
        $this->createLedgerByProduct();
        $this->createLedgerByPromotion();
        $this->createLedgerByService();

        $this->createBalancesheet();
        $this->createBalancesheetBifurcation();
        $this->createBalancesheetTillDate();
        $this->createBalancesheetTillDateBifurcation();

        $this->createTrialBalance();
        $this->createTrialBalanceYearly();

        $this->createIncomeStatement();
        $this->createIncomeStatementBifurcation();

        $this->createSurplus();
        $this->createSurplusTillDate();

        $this->createCashReport();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('drop function if exists cash_report');

        DB::unprepared('drop function if exists surplus_till_date');
        DB::unprepared('drop function if exists surplus');

        DB::unprepared('drop function if exists income_statement_bifurcation');
        DB::unprepared('drop function if exists income_statement');

        DB::unprepared('drop function if exists trial_balance_yearly');
        DB::unprepared('drop function if exists trial_balance');

        DB::unprepared('drop function if exists balancesheet_till_date_bifurcation');
        DB::unprepared('drop function if exists balancesheet_till_date');
        DB::unprepared('drop function if exists balancesheet_bifurcation');
        DB::unprepared('drop function if exists balancesheet');

        DB::unprepared('drop function if exists ledger_by_service');
        DB::unprepared('drop function if exists ledger_by_promotion;');
        DB::unprepared('drop function if exists ledger_by_product;');
        DB::unprepared('drop function if exists ledger_by_employee;');
        DB::unprepared('drop function if exists ledger_by_discount;');
        DB::unprepared('drop function if exists ledger_by_account_head');
        DB::unprepared('drop function if exists ledger');

        DB::unprepared('drop function if exists find_schedule');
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

    private function createLedger()
    {
        $ledger = "
            CREATE FUNCTION public.ledger(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createLedgerByAccountHead()
    {
        $ledger = "
            CREATE FUNCTION public.ledger_by_account_head(_client_id bigint, _from_date date, _to_date date, _account_head_id varchar)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.account_head_id = _account_head_id
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createLedgerByDiscount()
    {
        $ledger = "
            CREATE FUNCTION public.ledger_by_discount(_client_id bigint, _from_date date, _to_date date, _discount_id bigint)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.account_cashbook_id in (
                            select ent.account_cashbook_id from entries ent where ent.discount_id = _discount_id
                        )
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createLedgerByEmployee()
    {
        $ledger = "
            CREATE FUNCTION public.ledger_by_employee(_client_id bigint, _from_date date, _to_date date, _employee_id bigint)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.account_cashbook_id in (
                            select ent.account_cashbook_id from entries ent where ent.employee_id = _employee_id
                        )
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createLedgerByProduct()
    {
        $ledger = "
            CREATE FUNCTION public.ledger_by_product(_client_id bigint, _from_date date, _to_date date, _product_id bigint)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.account_cashbook_id in (
                            select ent.account_cashbook_id from entries ent where ent.product_id = _product_id
                        )
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createLedgerByPromotion()
    {
        $ledger = "
            CREATE FUNCTION public.ledger_by_promotion(_client_id bigint, _from_date date, _to_date date, _promotion_id bigint)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.account_cashbook_id in (
                            select ent.account_cashbook_id from entries ent where ent.promotion_id = _promotion_id
                        )
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createLedgerByService()
    {
        $ledger = "
            CREATE FUNCTION public.ledger_by_service(_client_id bigint, _from_date date, _to_date date, _service_id bigint)
            RETURNS TABLE(
                account_cashbook_id bigint,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cb.tx_date, cb.voucher_number, cb.narration, cb.cheque_number, cb.bank_name, cb.bank_branch,
                        case when d.dr_id is null then d.cr_id else d.dr_id end account_head_id, d.*
                    from account_cashbooks cb
                    inner join account_cashbook_entries d on cb.id = d.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ), transaction_detail as (
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.account_head_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ', e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ', e.product_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ', e.employee_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ', e.discount_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ', e.promotion_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ), ledger_report as (
                    select e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.account_cashbook_id in (
                            select ent.account_cashbook_id from entries ent where ent.service_id = _service_id
                        )
                    group by e.account_cashbook_id, e.account_head_title, e.tx_date, e.voucher_number, e.narration
                )
                select lr.account_cashbook_id, lr.account_head_title, lr.tx_date,
                    lr.voucher_number, td.account_head_detail, lr.narration, lr.dr_amount, lr.cr_amount
                from ledger_report lr
                left join transaction_detail td on lr.account_cashbook_id = td.account_cashbook_id
                order by lr.account_head_title, lr.account_cashbook_id;
            END;
            $$;
        ";

        DB::unprepared($ledger);
    }

    private function createBalancesheet()
    {
        $balancesheet = "
            CREATE FUNCTION public.balancesheet(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(level_one_title varchar, level_two_title varchar, amount numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c.level_one_title, c.level_two_title,
                    coalesce(
                        case when c.level_one_id = 'non_current_assets' or c.level_one_id = 'current_assets'
                            then sum(e.dr_amount - e.cr_amount)
                            else sum(e.cr_amount - e.dr_amount)
                        end, 0
                    ) amount
                from (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ) e
                right join  (
                    select a.id level_one_id, a.title level_one_title,
                        b.id level_two_id, b.title level_two_title,
                        c.id, c.title level_three_title
                    from coa_level_3 c
                    left join coa_level_2 as b on b.id = c.level_two_id
                    left join coa_level_1 as a on a.id = b.level_one_id
                    where a.id in ('non_current_assets', 'current_assets', 'equity', 'non_current_liabilities', 'current_liabilities')
                ) c on c.id = e.head_id
                group by c.level_one_id, c.level_two_id, c.level_one_title, c.level_two_title
                order by c.level_one_id asc, c.level_two_id asc;
            END;
            $$;
        ";

        DB::unprepared($balancesheet);
    }

    private function createBalancesheetBifurcation()
    {
        $balancesheet = "
            CREATE FUNCTION public.balancesheet_bifurcation(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(level_two_title varchar, level_three_title varchar, amount numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c.level_two_title, c.level_three_title,
                    coalesce(
                        case when c.level_one_id = 'non_current_assets' or c.level_one_id = 'current_assets'
                            then sum(e.dr_amount - e.cr_amount)
                            else sum(e.cr_amount - e.dr_amount)
                        end, 0
                    ) amount
                from (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ) e
                right join  (
                    select a.id level_one_id, a.title level_one_title,
                        b.id level_two_id, b.title level_two_title,
                        c.id, c.title level_three_title
                    from coa_level_3 c
                    left join coa_level_2 as b on b.id = c.level_two_id
                    left join coa_level_1 as a on a.id = b.level_one_id
                    where a.id in ('non_current_assets', 'current_assets', 'equity', 'non_current_liabilities', 'current_liabilities')
                ) c on c.id = e.head_id
                group by c.level_one_id, c.level_two_id, c.id, c.level_two_title, c.level_three_title
                order by c.level_one_id asc, c.level_two_id asc, c.id asc;
            END;
            $$;
        ";

        DB::unprepared($balancesheet);
    }

    private function createBalancesheetTillDate()
    {
        $balancesheet = "
            CREATE FUNCTION public.balancesheet_till_date(_client_id bigint, _till_date date)
            RETURNS TABLE(level_one_title varchar, level_two_title varchar, amount numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c.level_one_title, c.level_two_title,
                    coalesce(
                        case when c.level_one_id = 'non_current_assets' or c.level_one_id = 'current_assets'
                            then sum(e.dr_amount - e.cr_amount)
                            else sum(e.cr_amount - e.dr_amount)
                        end, 0
                    ) amount
                from (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date <= _till_date
                ) e
                right join  (
                    select a.id level_one_id, a.title level_one_title,
                        b.id level_two_id, b.title level_two_title,
                        c.id, c.title level_three_title
                    from coa_level_3 c
                    left join coa_level_2 as b on b.id = c.level_two_id
                    left join coa_level_1 as a on a.id = b.level_one_id
                    where a.id in ('non_current_assets', 'current_assets', 'equity', 'non_current_liabilities', 'current_liabilities')
                ) c on c.id = e.head_id
                group by c.level_one_id, c.level_two_id, c.level_one_title, c.level_two_title
                order by c.level_one_id asc, c.level_two_id asc;
            END;
            $$;
        ";

        DB::unprepared($balancesheet);
    }

    private function createBalancesheetTillDateBifurcation()
    {
        $balancesheet = "
            CREATE FUNCTION public.balancesheet_till_date_bifurcation(_client_id bigint, _till_date date)
            RETURNS TABLE(level_two_title varchar, level_three_title varchar, amount numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c.level_two_title, c.level_three_title,
                    coalesce(
                        case when c.level_one_id = 'non_current_assets' or c.level_one_id = 'current_assets'
                            then sum(e.dr_amount - e.cr_amount)
                            else sum(e.cr_amount - e.dr_amount)
                        end, 0
                    ) amount
                from (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date <= _till_date
                ) e
                right join  (
                    select a.id level_one_id, a.title level_one_title,
                        b.id level_two_id, b.title level_two_title,
                        c.id, c.title level_three_title
                    from coa_level_3 c
                    left join coa_level_2 as b on b.id = c.level_two_id
                    left join coa_level_1 as a on a.id = b.level_one_id
                    where a.id in ('non_current_assets', 'current_assets', 'equity', 'non_current_liabilities', 'current_liabilities')
                ) c on c.id = e.head_id
                group by c.level_one_id, c.level_two_id, c.id, c.level_two_title, c.level_three_title
                order by c.level_one_id asc, c.level_two_id asc, c.id asc;
            END;
            $$;
        ";

        DB::unprepared($balancesheet);
    }

    private function createTrialBalance()
    {
        $trialBalance = '
            CREATE FUNCTION public.trial_balance(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(account_head_id varchar, account_head_title varchar, debit numeric, credit numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select t.account_head_id, c.title account_head_title, sum(t.dr) debit, sum(t.cr) credit
                from (
                    select case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end account_head_id,
                        sum(case when cbd.dr_amount-cbd.cr_amount > 0 then cbd.dr_amount-cbd.cr_amount else 0 end) dr,
                        sum(case when cbd.dr_amount-cbd.cr_amount < 0 then cbd.cr_amount-cbd.dr_amount else 0 end) cr
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                    group by account_head_id
                ) t, coa_level_3 c
                where c.id = t.account_head_id
                group by t.account_head_id, c.title
                order by t.account_head_id;
            END;
            $$;
        ';

        DB::unprepared($trialBalance);
    }

    private function createTrialBalanceYearly()
    {
        $trialBalance = '
            CREATE FUNCTION public.trial_balance_yearly(_client_id bigint, _trial_balance_year integer)
            RETURNS TABLE(
                level_two_title varchar,
                level_three_title varchar,
                account_head_id varchar,
                previous_debit numeric,
                previous_credit numeric,
                current_debit numeric,
                current_credit numeric,
                balance_debit numeric,
                balance_credit numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c2.title level_two_title, c3.title level_three_title, t.*
                from (
                    select case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end account_head_id,
                        sum(case when cb.tx_year < _trial_balance_year then cbd.dr_amount else 0 end) previous_debit,
                        sum(case when cb.tx_year < _trial_balance_year then cbd.cr_amount else 0 end) previous_credit,
                        sum(case when cb.tx_year = _trial_balance_year then cbd.dr_amount else 0 end) current_debit,
                        sum(case when cb.tx_year = _trial_balance_year then cbd.cr_amount else 0 end) current_credit,
                        sum(cbd.dr_amount) balance_debit,
                        sum(cbd.cr_amount) balance_credit
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_year <= _trial_balance_year
                    group by account_head_id, cb.tx_year
                ) t
                left join coa_level_3 c3 on c3.id = t.account_head_id
                left join coa_level_2 c2 on c2.id = c3.level_two_id;
            END;
            $$;
        ';

        DB::unprepared($trialBalance);
    }

    private function createIncomeStatement()
    {
        $incomeStatement = "
            CREATE FUNCTION public.income_statement(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(level_one_title varchar, level_two_title varchar, amount numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c.level_one_title, c.level_two_title,
                    coalesce(case when c.level_one_id = 'expenditure'
                        then sum(e.dr_amount - e.cr_amount)
                        else sum(e.cr_amount - e.dr_amount)
                    end, 0) amount
                from (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ) e
                right join  (
                    select a.id level_one_id, a.title level_one_title,
                        b.id level_two_id, b.title level_two_title,
                        c.id, c.title level_three_title
                    from coa_level_3 c
                    left join coa_level_2 as b on b.id = c.level_two_id
                    left join coa_level_1 as a on a.id = b.level_one_id
                    where a.id in ('income', 'other_income', 'expenditure')
                ) c on c.id = e.head_id
                group by c.level_one_id, c.level_two_id, c.level_one_title, c.level_two_title
                order by c.level_one_id asc, c.level_two_id asc;
            END;
            $$;
        ";

        DB::unprepared($incomeStatement);
    }

    private function createIncomeStatementBifurcation()
    {
        $incomeStatement = "
            CREATE FUNCTION public.income_statement_bifurcation(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(level_two_title varchar, level_three_title varchar, title_type text, title text, amount numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                select c.level_two_title, c.level_three_title,
                    case when e.service_name is null
                        then
                            case when e.product_name is null
                                then
                                    case when e.promotion_name is null
                                        then
                                            case when e.discount_name is null
                                                then
                                                    case when e.employee_name is null
                                                        then ''
                                                        else 'EMPLOYEE'
                                                    end
                                                else 'DISCOUNT'
                                            end
                                        else 'PROMOTION'
                                    end
                                else 'PRODUCT'
                            end
                        else 'SERVICE'
                    end title_type,
                    concat(
                        coalesce(e.service_name, ''),
                        coalesce(e.product_name, ''),
                        coalesce(e.promotion_name, ''),
                        coalesce(e.discount_name, ''),
                        coalesce(e.employee_name, '')
                    ) title,
                    coalesce(case when c.level_one_id = 'expenditure'
                        then sum(e.dr_amount - e.cr_amount)
                        else sum(e.cr_amount - e.dr_amount)
                    end, 0) amount
                from (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount,
                        cbd.service_name, cbd.product_name, cbd.promotion_name, cbd.discount_name, cbd.employee_name
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                ) e
                right join  (
                    select b.level_one_id, b.id level_two_id, c.id, b.title level_two_title, c.title level_three_title
                    from coa_level_3 c
                    left join coa_level_2 b on b.id = c.level_two_id
                    where c.level_one_id in ('income', 'other_income', 'expenditure')
                ) c on c.id = e.head_id
                group by c.level_one_id, c.level_two_id, c.id,
                    c.level_two_title, c.level_three_title,
                    e.service_name, e.product_name, e.promotion_name, e.discount_name, e.employee_name
                order by c.level_one_id, c.level_two_id, c.id, title_type, title;
            END;
            $$;
        ";

        DB::unprepared($incomeStatement);
    }

    private function createSurplus()
    {
        $surplus = "
            CREATE FUNCTION public.surplus(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(surplus numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                )
                select (
                    coalesce(sum(case when c.level_one_id in ('income', 'other_income') then e.cr_amount-e.dr_amount else 0 end), 0) -
                    coalesce(sum(case when c.level_one_id = 'expenditure' then e.dr_amount-e.cr_amount else 0 end), 0)
                    ) surplus
                from entries e
                left join  (
                    select c.level_one_id, c.level_two_id, c.id
                    from coa_level_3 c
                    where c.level_one_id in ('income', 'other_income', 'expenditure')
                ) c on c.id = e.head_id;
            END;
            $$;
        ";

        DB::unprepared($surplus);
    }

    private function createSurplusTillDate()
    {
        $surplus = "
            CREATE FUNCTION public.surplus_till_date(_client_id bigint, _till_date date)
            RETURNS TABLE(surplus numeric) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select cbd.account_cashbook_id, case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.dr_amount, cbd.cr_amount
                    from account_cashbooks cb
                    inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                    where cb.client_id = _client_id and cb.tx_date <= _till_date
                )
                select (
                    coalesce(sum(case when c.level_one_id in ('income', 'other_income') then e.cr_amount-e.dr_amount else 0 end), 0) -
                    coalesce(sum(case when c.level_one_id = 'expenditure' then e.dr_amount-e.cr_amount else 0 end), 0)
                    ) surplus
                from entries e
                left join  (
                    select c.level_one_id, c.level_two_id, c.id
                    from coa_level_3 c
                    where c.level_one_id in ('income', 'other_income', 'expenditure')
                ) c on c.id = e.head_id;
            END;
            $$;
        ";

        DB::unprepared($surplus);
    }

    private function createCashReport()
    {
        $cashReport = "
            CREATE FUNCTION public.cash_report(_client_id bigint, _from_date date, _to_date date)
            RETURNS TABLE(
                payment_option_code varchar,
                account_head_title varchar,
                tx_date date,
                voucher_number varchar,
                account_head_detail text,
                narration text,
                dr_amount numeric,
                cr_amount numeric
            ) LANGUAGE plpgsql
            AS $$
            BEGIN
                RETURN QUERY
                with entries as (
                    select t.*, c.title level_three_title
                    from (
                        select cb.tx_date, cb.voucher_number, cb.narration,
                            cb.payment_option_code, cb.cheque_number, cb.bank_name, cb.bank_branch,
                            case when cbd.dr_id is null then cbd.cr_id else cbd.dr_id end head_id, cbd.*
                        from account_cashbooks cb
                        inner join account_cashbook_entries cbd on cb.id = cbd.account_cashbook_id
                        where cb.client_id = _client_id and cb.tx_date between _from_date and _to_date
                            and cb.payment_option_code IN ('CASH', 'CHEQUE', 'CREDIT_CARD', 'DEBIT_CARD')
                    ) t left join coa_level_3 c on head_id = c.id
                )
                select cr.payment_option_code, cr.account_head_title, cr.tx_date,
                    cr.voucher_number, th.account_head_detail, cr.narration, cr.dr_amount, cr.cr_amount
                from (
                    -- find sum of cr and dr for each head in each transaction
                    select e.account_cashbook_id, e.head_id, e.level_three_title as account_head_title,
                        e.payment_option_code, e.tx_date, e.voucher_number, e.narration,
                        sum(e.dr_amount) dr_amount, sum(e.cr_amount) cr_amount
                    from entries e
                    where e.head_id = 'cash_at_bank' or e.head_id = 'cash_in_hand'
                    group by e.account_cashbook_id, e.head_id, e.level_three_title, e.payment_option_code,
                        e.tx_date, e.voucher_number, e.narration
                ) cr
                left join (
                    -- find all account heads for each transaction
                    select e.account_cashbook_id,
                        concat(case when e.cheque_number is null then '' else concat('[Cheque: ',e.cheque_number,' - Bank: ',e.bank_name,' - Branch: ',e.bank_branch,']') end,
                            array_to_string(array_agg(
                                concat(' [', e.level_three_title, ']',
                                    case when e.service_name is null then '' else concat(' [Service: ',e.service_name,']') end,
                                    case when e.product_name is null then '' else concat(' [Product: ',e.product_name,']') end,
                                    case when e.promotion_name is null then '' else concat(' [Promotion: ',e.promotion_name,']') end,
                                    case when e.discount_name is null then '' else concat(' [Discount: ',e.discount_name,']') end,
                                    case when e.employee_name is null then '' else concat(' [Employee: ',e.employee_name,']') end
                                )
                            ), ' ')
                        ) account_head_detail
                    from entries e
                    group by e.account_cashbook_id, e.cheque_number, e.bank_name, e.bank_branch
                ) th on cr.account_cashbook_id = th.account_cashbook_id
                order by cr.payment_option_code asc, cr.tx_date asc, cr.account_cashbook_id asc;
            END;
            $$;
        ";

        DB::unprepared($cashReport);
    }
}
