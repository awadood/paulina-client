<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates all the employee management tables
 * 
 * @author Abdul Wadood <abdul.wadood@paulina.care>
 * @since 11th December 2022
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
            $table->integer('year_month');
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
            $table->integer('year_month');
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
            $table->integer('year_month');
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
            $table->integer('year_month');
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
            $table->integer('year_month');
            $table->decimal('employer_contribution');
            $table->decimal('employee_contribution');
            $table->decimal('taken_amount');
            $table->decimal('recovery_amount');
            $table->boolean('recovery');
            $table->decimal('loan_remaining_balance');
            $table->decimal('gratuity_running_balance')->default(0);
            $table->date('journal_tx_date')->nullable();
            $table->integer('voucher_number')->nullable();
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
            $table->integer('voucher_number');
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
            $table->text('notes')->nullable();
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
            $table->integer('voucher_number')->nullable();
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('employee_dates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date');
            $table->smallInteger('notify_before_days')->default(0);
            $table->unsignedBigInteger('date_type_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->unique(['employee_id', 'date_type_id']);

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('date_type_id')->references('id')->on('date_types');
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
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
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
    }
};
