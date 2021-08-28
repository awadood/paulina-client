<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class CreateSasTables. It creates all the database
 * @author Abdul Wadood
 */
class CreateSasTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointment_payment_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('appointment_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('discount_types', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('invoice_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('marital_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('promotion_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('payment_options', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('survey_question_types', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('survey_summary_action_types', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('core_config', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('label');
            $table->string('default_value')->nullable();
            $table->boolean('required_by_client')->default(false);
            $table->boolean('active')->default(true);
            $table->string('notes')->nullable();
        });
        Schema::create('packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->smallInteger('duration');
            $table->unsignedBigInteger('modified_by');
            $table->timestamps();

            $table->foreign('modified_by')->references('id')->on('users');
        });
        Schema::create('clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('contact_person');
            $table->string('contact_number');
            $table->timestamp('package_expiry')->useCurrent();
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('package_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('package_id')->references('id')->on('packages');
            $table->foreign('user_id')->references('id')->on('users');
        });
        Schema::create('logins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamp('login_at');
            $table->timestamp('logout_at')->nullable();
            $table->unsignedBigInteger('user_id');

            $table->index('user_id');

            $table->foreign('user_id')->references('id')->on('users');
        });
        Schema::create('client_branches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('office');
            $table->string('street');
            $table->string('postcode');
            $table->string('city');
            $table->string('country_code');
            $table->string('phone_number');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('client_renewals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('from_date');
            $table->date('to_date');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('core_config_data', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('config_value');
            $table->string('core_config_code');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('core_config_code')->references('code')->on('core_config');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('document_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->comment('possible types are Agreements, Contracts, Goals, Policies, Violations');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('important_dates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('countries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('name');
            $table->smallInteger('dial_code');
            $table->string('currency_name');
            $table->string('currency_symbol');
            $table->string('currency_code');
        });
        Schema::create('service_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'name']);

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('income_sources', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->smallInteger('duration');
            $table->decimal('retail_price');
            $table->decimal('cost_price')->nullable();
            $table->text('cost_notes')->nullable();
            $table->decimal('commission');
            $table->text('additional_info')->nullable();
            $table->boolean('active')->default(true);
            $table->string('income_source_code');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('income_source_code')->references('code')->on('income_sources');
            $table->foreign('group_id')->references('id')->on('service_groups');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('customer_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'name']);

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('contact_number');
            $table->string('email')->nullable();
            $table->string('title')->nullable();
            $table->date('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->text('skin_conditions')->nullable();
            $table->boolean('can_make_appointment')->default(true);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('contact_number');

            $table->foreign('group_id')->references('id')->on('customer_groups');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('appointments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('appointment_date');
            $table->boolean('walked_in');
            $table->string('customer_name');
            $table->string('contact_number');
            $table->string('particular_products')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index(['client_id', 'appointment_date']);
            $table->index('contact_number', null, 'hash');
            $table->index('customer_id', null, 'hash');

            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('leaves', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->smallInteger('allowed_leaves');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('salary_allowances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('salary_deductions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->boolean('gratuity');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('salary_increments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('salary_bonuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('employee_designations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('employee_education_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('resident_id');
            $table->string('legal_name');
            $table->string('calling_name');
            $table->string('legal_designation');
            $table->date('dob');
            $table->string('nationality');
            $table->string('contact_number');
            $table->boolean('has_dependants')->default(false);
            $table->string('employee_number')->nullable();
            $table->date('joining_date');
            $table->date('termination_date')->nullable();
            $table->string('termination_reason')->nullable();
            $table->string('email')->nullable();
            $table->string('address');
            $table->string('emergency_contact_person');
            $table->string('emergency_contact_number');
            $table->string('additional_info')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('specialist')->default(true);
            $table->boolean('active')->default(true);
            $table->string('gender');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('education_level_id');
            $table->unsignedBigInteger('designation_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('registered_by');
            $table->unsignedBigInteger('modified_by');
            $table->unsignedBigInteger('client_branch_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('client_id');

            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('education_level_id')->references('id')->on('employee_education_levels');
            $table->foreign('designation_id')->references('id')->on('employee_designations');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('registered_by')->references('id')->on('users');
            $table->foreign('modified_by')->references('id')->on('users');
            $table->foreign('client_branch_id')->references('id')->on('client_branches');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('employee_service', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_dependants', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('relationship');
            $table->date('dob')->nullable();
            $table->date('relationship_start')->nullable();
            $table->date('relationship_end')->nullable();
            $table->boolean('alive');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_allowances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->unsignedBigInteger('allowance_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('allowance_id')->references('id')->on('salary_allowances');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_allowance_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->smallInteger('year_month');
            $table->unsignedBigInteger('allowance_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('allowance_id')->references('id')->on('salary_allowances');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_deductions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->unsignedBigInteger('deduction_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('deduction_id')->references('id')->on('salary_deductions');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_deduction_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->smallInteger('year_month');
            $table->unsignedBigInteger('deduction_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('deduction_id')->references('id')->on('salary_deductions');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_increments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->unsignedBigInteger('increment_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('increment_id')->references('id')->on('salary_increments');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_increment_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->smallInteger('year_month');
            $table->unsignedBigInteger('increment_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('increment_id')->references('id')->on('salary_increments');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_bonuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->unsignedBigInteger('bonus_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('bonus_id')->references('id')->on('salary_bonuses');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_bonus_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->smallInteger('year_month');
            $table->unsignedBigInteger('bonus_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('bonus_id')->references('id')->on('salary_bonuses');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_gratuity_demands', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->date('demanded_at');
            $table->text('reason');
            $table->boolean('approved_by_manager')->default(false);
            $table->decimal('amount_approved_by_manager')->nullable();
            $table->boolean('approved_by_owner')->default(false);
            $table->decimal('amount_approved_by_owner')->nullable();
            $table->decimal('deduction_per_month');
            $table->smallInteger('total_installments');
            $table->timestamp('manager_approved_at')->nullable();
            $table->timestamp('owner_approved_at')->nullable();
            $table->smallInteger('service_duration_in_months');
            $table->decimal('pending_loan');
            $table->decimal('can_avail_upto');
            $table->decimal('total_gratuity_amount');
            $table->unsignedBigInteger('manager_id');
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('employee_id');

            $table->foreign('manager_id')->references('id')->on('users');
            $table->foreign('owner_id')->references('id')->on('clients');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_gratuity_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->smallInteger('year_month');
            $table->decimal('employer_contribution');
            $table->decimal('employee_contribution');
            $table->decimal('taken_amount');
            $table->decimal('recovery_amount');
            $table->boolean('recovery');
            $table->decimal('loan_remaining_balance');
            $table->decimal('gratuity_running_balance')->default(0);
            $table->date('journal_tx_date')->nullable();
            $table->string('voucher_number');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_sales_commissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('amount');
            $table->date('commission_date');
            $table->boolean('service_commission');
            $table->boolean('product_commission');
            $table->date('journal_tx_date');
            $table->string('voucher_number');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_leaves', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('from_date');
            $table->date('to_date');
            $table->decimal('leave_count');
            $table->string('reason')->nullable();
            $table->boolean('dismissed')->default(false);
            $table->boolean('approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->string('notes')->nullable();
            $table->boolean('adjustment_leave')->default(false);
            $table->unsignedBigInteger('leave_id');
            $table->unsignedBigInteger('approved_by');
            $table->unsignedBigInteger('modified_by');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('leave_id')->references('id')->on('leaves');
            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('modified_by')->references('id')->on('users');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('personal_pay')->default(0);
            $table->decimal('total_increments');
            $table->decimal('total_allowances');
            $table->decimal('total_deductions');
            $table->decimal('income_tax');
            $table->decimal('revised_salary');
            $table->decimal('running_basic_pay');
            $table->decimal('net_salary');
            $table->decimal('overtime_rate')->default(1);
            $table->boolean('current')->default(true);
            $table->text('increments_serialized')->nullable();
            $table->text('allowances_serialized')->nullable();
            $table->text('deductions_serialized')->nullable();
            $table->text('income_tax_serialized')->nullable();
            $table->string('account_number')->nullable();
            $table->string('branch_code')->nullable();
            $table->string('bank_name')->nullable();
            $table->unsignedBigInteger('modified_by');
            $table->unsignedBigInteger('employee_id');

            $table->foreign('modified_by')->references('id')->on('users');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_salary_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('personal_pay')->default(0);
            $table->decimal('total_increments');
            $table->decimal('total_allowances');
            $table->decimal('total_deductions');
            $table->decimal('total_overtime');
            $table->decimal('total_income_tax');
            $table->decimal('net_salary');
            $table->text('increments_serialized')->nullable();
            $table->text('allowances_serialized')->nullable();
            $table->text('deductions_serialized')->nullable();
            $table->text('overtime_serialized')->nullable();
            $table->text('income_tax_serialized')->nullable();
            $table->text('salary_serialized');
            $table->boolean('approved_by_manager')->default(false);
            $table->boolean('approved_by_owner')->default(false);
            $table->date('journal_tx_date')->nullable();
            $table->string('voucher_number')->nullable();
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_dates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date');
            $table->smallInteger('notify_before_days')->default(0);
            $table->unsignedBigInteger('date_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->unique(['employee_id', 'date_id']);

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('date_id')->references('id')->on('important_dates');
        });
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('path');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('type_id')->references('id')->on('document_types');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('appointment_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('agenda_date');
            $table->boolean('employee_preferred')->default(false);
            $table->time('start_time');
            $table->time('end_time');
            $table->smallInteger('duration_calculated');
            $table->smallInteger('duration_reserved');
            $table->string('payment_status');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('appointment_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('payment_status')->references('code')->on('appointment_payment_statuses');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('appointment_id')->references('id')->on('appointments');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('appointment_service_statuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('appointment_service_id');
            $table->string('status');
            $table->unsignedBigInteger('modified_by');
            $table->timestamps();

            $table->foreign('appointment_service_id')->references('id')->on('appointment_services');
            $table->foreign('status')->references('code')->on('appointment_statuses');
            $table->foreign('modified_by')->references('id')->on('users');
        });
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('dr_amount');
            $table->decimal('cr_amount');
            $table->string('voucher_number');
            $table->date('transaction_date');
            $table->text('appointment_serialized');
            $table->boolean('is_adjustment')->default(false);
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('appointment_id');
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('appointment_id')->references('id')->on('appointments');
        });
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('total_appointment_services');
            $table->integer('canceled_appointment_services');
            $table->integer('refunded_appointment_services');
            $table->integer('total_purchased_products');
            $table->decimal('total_payments')->default(0);
            $table->decimal('outstanding_balance');
            $table->unsignedBigInteger('customer_id');
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers');
        });
        Schema::create('customer_identities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('contact_number');
            $table->string('notes')->nullable();
            $table->integer('customer_id');
            $table->timestamps();

            $table->index(['contact_number']);

            $table->foreign('customer_id')->references('id')->on('customers');
        });
        Schema::create('coa_level_1', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('title');
        });
        Schema::create('coa_level_2', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('title');
            $table->string('level_one_id');

            $table->foreign('level_one_id')->references('id')->on('coa_level_1');
        });
        Schema::create('coa_level_3', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('title');
            $table->string('level_two_id');
            $table->string('level_one_id');
            $table->timestamps();

            $table->foreign('level_two_id')->references('id')->on('coa_level_2');
            $table->foreign('level_one_id')->references('id')->on('coa_level_1');
        });
        Schema::create('discounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->decimal('amount');
            $table->boolean('active')->default(true);
            $table->string('discount_type_code');
            $table->unsignedBigInteger('customer_group_id')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('discount_type_code')->references('code')->on('discount_types');
            $table->foreign('customer_group_id')->references('id')->on('customer_groups');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('description');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index(['client_id', 'created_at']);

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('survey_questionnaires', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->string('description');
            $table->boolean('active')->default(true);
            $table->boolean('language_rtl')->default(true);
            $table->string('income_source_code');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('income_source_code')->references('code')->on('income_sources');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('survey_questions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('question');
            $table->boolean('active')->default(true);
            $table->string('question_type')->default(true);
            $table->unsignedBigInteger('questionnaire_id');
            $table->timestamps();

            $table->foreign('question_type')->references('code')->on('survey_question_types');
            $table->foreign('questionnaire_id')->references('id')->on('survey_questionnaires');
        });
        Schema::create('survey_question_options', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('question_id');

            $table->foreign('question_id')->references('id')->on('survey_questions');
        });
        Schema::create('surveys', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email');
            $table->boolean('contact_number');
            $table->unsignedBigInteger('questionnaire_id');
            $table->timestamps();

            $table->foreign('questionnaire_id')->references('id')->on('survey_questionnaires');
        });
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('answer');
            $table->unsignedBigInteger('option_id')->nullable();
            $table->unsignedBigInteger('question_id');
            $table->unsignedBigInteger('survey_id');
            $table->timestamps();

            $table->foreign('option_id')->references('id')->on('survey_question_options');
            $table->foreign('question_id')->references('id')->on('survey_questions');
            $table->foreign('survey_id')->references('id')->on('surveys');
        });
        Schema::create('survey_summaries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('summary_date');
            $table->smallInteger('spa_surveys');
            $table->smallInteger('salon_surveys');
            $table->smallInteger('spa_customer_visits')
                ->comment('must be calculated from invoices or appointments.');
            $table->smallInteger('salon_customer_visits')
                ->comment('must be calculated from invoices or appointments.');
            $table->text('summary')
                ->comment('Summary of either our surveys or third party serveys. '
                    . 'User will provide summary description and count of positve comments.');
            $table->smallInteger('positive_comments');
            $table->unsignedBigInteger('questionnaire_id')->nullable();
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('questionnaire_id')->references('id')->on('survey_questionnaires');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('survey_summary_actions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('description');
            $table->text('action_plan')->comment('action plans for each type i.e complaint/suggestions/etc');
            $table->boolean('action_plan_executed');
            $table->string('type_code');
            $table->unsignedBigInteger('survey_summary_id');
            $table->timestamps();

            $table->foreign('survey_summary_id')->references('id')->on('survey_summaries');
        });
        Schema::create('product_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'name']);

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('barcode');
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->string('usage')->nullable();
            $table->string('company')->nullable();
            $table->string('company_contact')->nullable();
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('group_id')->references('id')->on('product_groups');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('product_stocks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('product_stock_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('cost_price');
            $table->decimal('retail_price');
            $table->decimal('sale_commission')->default(0);
            $table->text('notes')->nullable();
            $table->smallInteger('quantity');
            $table->smallInteger('notify_stock_quantity');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_stock_id');
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('product_stock_id')->references('id')->on('product_stocks');
        });
        Schema::create('product_stock_item_statuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('in_stock');
            $table->boolean('low_stock');
            $table->decimal('cost_price');
            $table->decimal('retail_price');
            $table->decimal('sale_commission')->default(0);
            $table->smallInteger('quantity');
            $table->smallInteger('notify_stock_quantity');
            $table->unsignedBigInteger('product_stock_id');
            $table->unsignedBigInteger('product_id');

            $table->unique(['product_stock_id', 'product_id']);

            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('product_stock_id')->references('id')->on('product_stocks');
        });
        Schema::create('promotions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable(); // no use as it is related to coupon.
            $table->string('description');
            $table->timestamp('from_date');
            $table->timestamp('to_date');
            $table->smallInteger('uses_per_customer')->default(0);
            $table->boolean('active')->default(false);
            $table->text('rules_serialized');
            $table->smallInteger('sort_order')->default(0);
            $table->smallInteger('times_used')->default(0);
            $table->smallInteger('uses_per_coupon')->default(0); //no use as of now.
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('promotion_client_branches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('promotion_id');
            $table->unsignedBigInteger('client_branch_id');
            $table->timestamps();

            $table->foreign('promotion_id')->references('id')->on('promotions');
            $table->foreign('client_branch_id')->references('id')->on('client_branches');
        });
        // no use of coupons as of now. it will be considered in future.
        Schema::create('promotion_coupons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->smallInteger('usage_limit')->nullable();
            $table->smallInteger('usage_per_customer')->nullable();
            $table->smallInteger('times_used')->nullable();
            $table->timestamp('expiry')->nullable();
            $table->unsignedBigInteger('promotion_id');
            $table->timestamps();

            $table->foreign('promotion_id')->references('id')->on('promotions');
        });
        Schema::create('promotion_coupon_uses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->smallInteger('times_used');
            $table->unsignedBigInteger('promotion_coupon_id');
            $table->unsignedBigInteger('customer_id');

            $table->unique(['promotion_coupon_id', 'customer_id']);

            $table->foreign('promotion_coupon_id')->references('id')->on('promotion_coupons');
            $table->foreign('customer_id')->references('id')->on('customers');
        });
        Schema::create('promotion_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->smallInteger('times_used');
            $table->unsignedBigInteger('promotion_id');
            $table->unsignedBigInteger('customer_id');
            $table->timestamps();

            $table->unique(['promotion_id', 'customer_id']);

            $table->index(['promotion_id', 'customer_id']);
            $table->index(['customer_id', 'promotion_id']);

            $table->foreign('promotion_id')->references('id')->on('promotions');
            $table->foreign('customer_id')->references('id')->on('customers');
        });
        Schema::create('account_cashbooks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('voucher_number');
            $table->text('narration');
            $table->date('tx_date');
            $table->smallInteger('tx_year_month');
            $table->smallInteger('tx_year');
            $table->string('cheque_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('user_name');
            $table->boolean('is_adjustment')->default(false);
            $table->string('payment_option_code');
            $table->text('appointment_serialized');
            $table->text('discount_serialized')->nullable();
            $table->text('promotion_serialized')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_branch_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index(['client_id', 'client_branch_id']);
            $table->index(['client_id', 'client_branch_id', 'tx_date']);
            $table->index(['client_id', 'tx_date']);
            $table->index(['client_id', 'voucher_number']);

            $table->foreign('payment_option_code')->references('code')->on('payment_options');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_branch_id')->references('id')->on('client_branches');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('account_cashbook_entries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('dr_amount');
            $table->decimal('cr_amount');
            $table->string('service_name');
            $table->string('product_name');
            $table->string('employee_name');
            $table->string('discount_name');
            $table->string('promotion_name');
            $table->unsignedBigInteger('account_cashbook_id');
            $table->string('dr_id');
            $table->string('cr_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('discount_id');
            $table->unsignedBigInteger('promotion_id');
            $table->timestamps();

            $table->foreign('account_cashbook_id')->references('id')->on('account_cashbooks');
            $table->foreign('dr_id')->references('id')->on('coa_level_3');
            $table->foreign('cr_id')->references('id')->on('coa_level_3');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('discount_id')->references('id')->on('discounts');
            $table->foreign('promotion_id')->references('id')->on('promotions');
        });
        Schema::create('closed_months', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->smallInteger('year_month');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'year_month']);

            $table->index(['client_id', 'year_month']);

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('invoice_date');
            $table->string('invoice_number');
            $table->decimal('base_total')->default(0);
            $table->decimal('base_total_refunded')->default(0);
            $table->decimal('base_hidden_tax_amount')->default(0);
            $table->decimal('base_tax_amount')->default(0);
            $table->decimal('base_discount_amount')->default(0);
            $table->decimal('base_promotion_discount_amount')->default(0);
            $table->decimal('additional_discount_amount')->default(0);
            $table->string('additional_discount_desc')->nullable();
            $table->decimal('additional_charges')->default(0);
            $table->string('additional_charges_desc')->nullable();
            $table->decimal('grand_total')->default(0);
            $table->string('prepaid_package')->nullable();
            $table->decimal('receivable_amount')->default(0);
            $table->string('receivable_amount_reason')->nullable();
            $table->decimal('payable_amount')->default(0);
            $table->string('payable_amount_reason')->nullable();
            $table->text('particular_products_used')->nullable();
            $table->text('appointment_serialized')->nullable();
            $table->string('customer_name');
            $table->string('customer_contact');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->string('status');
            $table->unsignedBigInteger('cashbook_id');
            $table->unsignedBigInteger('client_branch_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index(['client_id', 'client_branch_id']);
            $table->index(['client_id', 'client_branch_id', 'invoice_date']);
            $table->index(['client_id', 'invoice_date']);
            $table->index(['client_id', 'invoice_number']);

            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('appointment_id')->references('id')->on('appointments');
            $table->foreign('status')->references('code')->on('invoice_statuses');
            $table->foreign('cashbook_id')->references('id')->on('account_cashbooks');
            $table->foreign('client_branch_id')->references('id')->on('client_branches');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('original_price')->default(0);
            $table->decimal('cost_price')->nullable();
            $table->decimal('selling_price')->default(0);
            $table->decimal('discounted_price')->default(0);
            $table->decimal('hidden_tax_amount')->default(0);
            $table->decimal('tax_amount')->default(0);
            $table->decimal('refunded_amount')->default(0);
            $table->decimal('discount_amount')->nullable();
            $table->string('discount_type_code')->nullable();
            $table->decimal('discount_value')->nullable();
            $table->text('discount_serialized')->nullable();
            $table->decimal('promotion_discount_amount')->nullable();
            $table->text('promotion_serialized')->nullable();
            $table->decimal('payable_amount')->default(0);
            $table->string('payable_amount_reason')->nullable();
            $table->smallInteger('quantity')->default(1);
            $table->decimal('commission')->default(0);
            $table->boolean('product_sale');
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('appointment_service_id')->nullable();
            $table->unsignedBigInteger('invoice_id');
            $table->unsignedBigInteger('cashbook_id');
            $table->unsignedBigInteger('client_branch_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('appointment_service_id')->references('id')->on('appointment_services');
            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->foreign('cashbook_id')->references('id')->on('account_cashbooks');
            $table->foreign('client_branch_id')->references('id')->on('client_branches');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('invoice_comments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('customer_notified')->default(true);
            $table->boolean('visible_on_front')->default(true);
            $table->unsignedBigInteger('invoice_id');
            $table->timestamps();

            $table->foreign('invoice_id')->references('id')->on('invoices');
        });
        Schema::create('expenses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('description');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('expense_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('tx_date');
            $table->decimal('amount');
            $table->text('description');
            $table->string('invoice_path')->nullable();
            $table->unsignedBigInteger('expense_id');
            $table->unsignedBigInteger('cashbook_id');
            $table->timestamps();

            $table->foreign('expense_id')->references('id')->on('expenses');
            $table->foreign('cashbook_id')->references('id')->on('account_cashbooks');
        });
        Schema::create('marketing_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('path');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('type_id')->references('id')->on('document_types');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('marketing_dates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date');
            $table->string('description');
            $table->smallInteger('notify_before_days')->default(0);
            $table->unsignedBigInteger('date_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('date_id')->references('id')->on('important_dates');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('marketing_projects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->text('notes');
            $table->decimal('total_expense');
            $table->date('date')->comment('for retrieving data, you must use select year(date), monthname(date)');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'date']);

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('legal_dates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date');
            $table->string('description');
            $table->smallInteger('notify_before_days')->default(0);
            $table->unsignedBigInteger('date_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('date_id')->references('id')->on('important_dates');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('work_schedule_selectors', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
            $table->string('description');
            $table->smallInteger('priority');
        });
        Schema::create('work_schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->string('day_name')->nullable();
            $table->boolean('active')->default(true);
            $table->string('selector');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('work_hours', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('work_schedule_id');
            $table->time('start_time');
            $table->time('end_time');

            $table->unique(['work_schedule_id', 'start_time']);

            $table->foreign('work_schedule_id')->references('id')->on('work_schedules');
        });
        Schema::create('attendances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date');
            $table->boolean('present');
            $table->boolean('notified');
            $table->smallInteger('late_minutes')->default(0);
            $table->unsignedBigInteger('work_hour_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->index(['date', 'employee_id']);

            $table->foreign('work_hour_id')->references('id')->on('work_hours');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('work_hours');
        Schema::dropIfExists('work_schedules');
        Schema::dropIfExists('work_schedule_selectors');
        Schema::dropIfExists('legal_dates');
        Schema::dropIfExists('marketing_projects');
        Schema::dropIfExists('marketing_dates');
        Schema::dropIfExists('marketing_documents');
        Schema::dropIfExists('expense_transactions');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('invoice_comments');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('closed_months');
        Schema::dropIfExists('account_cashbook_entries');
        Schema::dropIfExists('account_cashbooks');
        Schema::dropIfExists('promotion_customers');
        Schema::dropIfExists('promotion_coupon_uses');
        Schema::dropIfExists('promotion_coupons');
        Schema::dropIfExists('promotion_client_branches');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('product_stock_item_statuses');
        Schema::dropIfExists('product_stock_items');
        Schema::dropIfExists('product_stocks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_groups');
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('survey_question_options');
        Schema::dropIfExists('survey_questions');
        Schema::dropIfExists('surveys');
        Schema::dropIfExists('survey_summary_actions');
        Schema::dropIfExists('survey_summaries');
        Schema::dropIfExists('survey_questionnaires');
        Schema::dropIfExists('survey_question_types');
        Schema::dropIfExists('survey_summary_action_types');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('coa_level_3');
        Schema::dropIfExists('coa_level_2');
        Schema::dropIfExists('coa_level_1');
        Schema::dropIfExists('customer_identities');
        Schema::dropIfExists('customer_profiles');
        Schema::dropIfExists('customer_payments');
        Schema::dropIfExists('appointment_service_statuses');
        Schema::dropIfExists('appointment_services');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('customer_groups');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('client_renewals');
        Schema::dropIfExists('logins');
        Schema::dropIfExists('employee_documents');
        Schema::dropIfExists('employee_dates');
        Schema::dropIfExists('employee_salary_transactions');
        Schema::dropIfExists('employee_salaries');
        Schema::dropIfExists('employee_leaves');
        Schema::dropIfExists('employee_sales_commissions');
        Schema::dropIfExists('employee_gratuity_transactions');
        Schema::dropIfExists('employee_gratuity_demands');
        Schema::dropIfExists('employee_bonus_transactions');
        Schema::dropIfExists('employee_bonuses');
        Schema::dropIfExists('employee_increment_transactions');
        Schema::dropIfExists('employee_increments');
        Schema::dropIfExists('employee_deduction_transactions');
        Schema::dropIfExists('employee_deductions');
        Schema::dropIfExists('employee_allowance_transactions');
        Schema::dropIfExists('employee_allowances');
        Schema::dropIfExists('employee_dependants');
        Schema::dropIfExists('employee_service');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('employee_education_levels');
        Schema::dropIfExists('employee_designations');
        Schema::dropIfExists('salary_bonuses');
        Schema::dropIfExists('salary_increments');
        Schema::dropIfExists('salary_deductions');
        Schema::dropIfExists('salary_allowances');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('leaves');
        Schema::dropIfExists('important_dates');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('client_branches');
        Schema::dropIfExists('services');
        Schema::dropIfExists('income_sources');
        Schema::dropIfExists('service_groups');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('core_config_data');
        Schema::dropIfExists('core_config');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('payment_options');
        Schema::dropIfExists('promotion_statuses');
        Schema::dropIfExists('marital_statuses');
        Schema::dropIfExists('invoice_statuses');//i think it should be removed.
        Schema::dropIfExists('discount_types');
        Schema::dropIfExists('appointment_statuses');
        Schema::dropIfExists('appointment_payment_statuses');
    }
}
