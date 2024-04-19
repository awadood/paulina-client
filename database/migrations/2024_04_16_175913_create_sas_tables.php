<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates all the sas tables of the system
 * 
 * @author Abdul Wadood <abdul.wadood@paulina.care>
 * @since 24th June 2021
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
        Schema::create('payment_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('booking_states', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('discount_types', function (Blueprint $table) {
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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('attributes', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('core_config', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('label');
            $table->string('default_value')->nullable();
            $table->boolean('required_by_client')->default(false);
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
        });
        Schema::create('logins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamp('login_at');
            $table->timestamp('logout_at')->nullable();
            $table->unsignedBigInteger('user_id');

            $table->index('user_id');

            $table->foreign('user_id')->references('id')->on('users');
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
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('date_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('countries', function (Blueprint $table) {
            $table->string('iso_alpha_2')->primary();
            $table->string('iso_alpha_3');
            $table->string('name');
            $table->string('currency_name');
            $table->string('currency_code');
            $table->smallInteger('dial_code');
        });
        Schema::create('service_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('default')->default(false);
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
        Schema::create('tax_classes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('tax_rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->smallInteger('priority');
            $table->smallInteger('position');
            $table->boolean('calculate_subtotal')->default(false);
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('tax_rates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->comment('e.g. US-CA-*-Rate 1, US-NY-*-Rate 1');
            $table->decimal('amount');
            $table->boolean('is_percentage');
            $table->boolean('refundable');
            $table->string('country_code');
            $table->string('region_code');
            $table->string('post_code');
            $table->boolean('zip_is_range')->nullable();
            $table->integer('zip_from')->nullable();
            $table->integer('zip_to')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('tax_calculations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tax_rate_id');
            $table->unsignedBigInteger('tax_rule_id');
            $table->unsignedBigInteger('customer_tax_class_id');
            $table->unsignedBigInteger('service_or_product_tax_class_id');

            $table->foreign('tax_rate_id')->references('id')->on('tax_rates');
            $table->foreign('tax_rule_id')->references('id')->on('tax_rules');
            $table->foreign('customer_tax_class_id')->references('id')->on('tax_classes');
            $table->foreign('service_or_product_tax_class_id')->references('id')->on('tax_classes');
        });
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->smallInteger('duration');
            $table->decimal('retail_price');
            $table->decimal('cost_price')->nullable();
            $table->decimal('commission');
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->string('income_source_code');
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('tax_class_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('income_source_code')->references('code')->on('income_sources');
            $table->foreign('group_id')->references('id')->on('service_groups');
            $table->foreign('tax_class_id')->references('id')->on('tax_classes');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('customer_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('default')->default(false);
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
            $table->string('profession')->nullable();
            $table->date('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->text('conditions')->nullable()->comment('skin/hair condition');
            $table->boolean('booking_allowed')->default(true);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('contact_number');

            $table->unique(['client_id', 'contact_number']);

            $table->foreign('group_id')->references('id')->on('customer_groups');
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
        Schema::create('designations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->unsignedBigInteger('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('education_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->smallInteger('priority');
        });
        Schema::create('employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('resident_id');
            $table->string('legal_name');
            $table->string('calling_name')->nullable();
            $table->string('legal_designation')->nullable();
            $table->date('dob')->nullable();
            $table->string('nationality');
            $table->string('contact_number');
            $table->boolean('has_dependants')->default(false);
            $table->string('employee_number')->nullable();
            $table->date('joining_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->string('termination_reason')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('emergency_contact_person')->nullable();
            $table->string('emergency_contact_number')->nullable();
            $table->string('additional_info')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('specialist')->default(true);
            $table->string('gender');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('education_level_id');
            $table->unsignedBigInteger('designation_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('registered_by');
            $table->unsignedBigInteger('modified_by');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('client_id');

            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('education_level_id')->references('id')->on('education_levels');
            $table->foreign('designation_id')->references('id')->on('designations');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('registered_by')->references('id')->on('users');
            $table->foreign('modified_by')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('employee_service', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('employee_id');

            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
        Schema::create('packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('bills', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('billing_date');
            $table->integer('tx_year_month');
            $table->decimal('subtotal');
            $table->decimal('discount');
            $table->decimal('promotion');
            $table->decimal('tax');
            $table->decimal('previous_balance');
            $table->decimal('total');
            $table->decimal('cash');
            $table->decimal('credit_card');
            $table->decimal('debit_card');
            $table->decimal('balance');
            $table->boolean('adjust_balance');
            $table->boolean('is_canceled');
            $table->boolean('is_closed')->default(false)->comment('closed means no more editing. Journal entries has been passed');
            $table->text('notes')->nullable();
            $table->string('user_name');
            $table->text('bookings_serialized')->nullable()->comment('It is an array of bookings');
            $table->text('discount_serialized')->nullable()->comment('only one discount is applicable');
            $table->text('promotions_serialized')->nullable()->comment('It is an array of promotions');
            $table->text('products_serialized')->nullable()->comment('It is an array of products');
            $table->text('taxes_serialized')->nullable()->comment('It is an array keyed as gst, vat, other, models');
            $table->text('vouchers_serialized')->comment('Vouchers: each voucher array is keyed as journal, entries, arrear');
            $table->text('package_serialized')->nullable();
            $table->unsignedBigInteger('package_id')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('package_id', null, 'hash');
            $table->index(['client_id', 'billing_date']);
            $table->index(['client_id', 'customer_id']);
            $table->index(['client_id', 'tx_year_month']);

            $table->foreign('package_id')->references('id')->on('packages');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('bill_refunds', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('refund_date');
            $table->decimal('subtotal');
            $table->decimal('discount');
            $table->decimal('promotion')->comment('may never be used');
            $table->decimal('tax');
            $table->decimal('total_refunded');
            $table->text('notes')->nullable();
            $table->string('user_name');
            $table->text('bookings_serialized')->nullable();
            $table->text('discount_serialized')->nullable();
            $table->text('promotion_serialized')->nullable()->comment('may never be used');
            $table->text('products_serialized')->nullable();
            $table->text('taxes_serialized')->nullable();
            $table->text('package_serialized')->nullable()->comment('may never be used');
            $table->unsignedBigInteger('bill_id');
            $table->unsignedBigInteger('package_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->index('bill_id', null, 'hash');

            $table->foreign('bill_id')->references('id')->on('bills');
            $table->foreign('package_id')->references('id')->on('packages');
            $table->foreign('user_id')->references('id')->on('users');
        });
        Schema::create('bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('customer_name');
            $table->string('contact_number');
            $table->date('agenda_date');
            $table->boolean('walked_in');
            $table->boolean('employee_preferred')->default(false);
            $table->time('start_time')->nullable()->comment('It should be null for quick sales. It can be displayed as whole day event on agenda.');
            $table->time('end_time')->nullable()->comment('same as comments on start_time');
            $table->smallInteger('reserved_duration');
            $table->decimal('final_price')->nullable();
            $table->string('current_state');
            $table->string('payment_status');
            $table->unsignedBigInteger('bill_id')->nullable();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index(['client_id', 'agenda_date']);
            $table->index(['client_id', 'employee_id']);
            $table->index(['client_id', 'service_id']);
            $table->index('contact_number', null, 'hash');
            $table->index('customer_id', null, 'hash');

            $table->foreign('current_state')->references('code')->on('booking_states');
            $table->foreign('payment_status')->references('code')->on('payment_statuses');
            $table->foreign('bill_id')->references('id')->on('bills');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('booking_statuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('booking_id');
            $table->string('state_code');
            $table->unsignedBigInteger('modified_by');
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings');
            $table->foreign('state_code')->references('code')->on('booking_states');
            $table->foreign('modified_by')->references('id')->on('users');
        });
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('value');
            $table->string('attribute_code');
            $table->unsignedBigInteger('customer_id');
            $table->timestamps();

            $table->foreign('attribute_code')->references('code')->on('attributes');
            $table->foreign('customer_id')->references('id')->on('customers');
        });
        Schema::create('customer_identities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('contact_number');
            $table->text('notes')->nullable();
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
        Schema::create('product_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->boolean('default')->default(false);
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'name']);

            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('barcode')->nullable();
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->string('usage')->nullable();
            $table->string('company')->nullable();
            $table->string('company_contact')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('tax_class_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('group_id')->references('id')->on('product_groups');
            $table->foreign('tax_class_id')->references('id')->on('tax_classes');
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
            $table->decimal('sales_commission')->default(0);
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
            $table->decimal('sales_commission')->default(0);
            $table->text('notes')->nullable();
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
            $table->text('rules_serialized');
            $table->smallInteger('sort_order')->default(0);
            $table->smallInteger('times_used')->default(0);
            $table->smallInteger('uses_per_coupon')->default(0); //no use as of now.
            $table->boolean('active')->default(false);
            $table->string('status');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('client_id');

            $table->foreign('client_id')->references('id')->on('clients');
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
        Schema::create('promotion_customer', function (Blueprint $table) {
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
        Schema::create('journals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tx_type');
            $table->date('tx_date');
            $table->integer('voucher_number');
            $table->integer('tx_year_month');
            $table->text('narration');
            $table->string('cheque_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->boolean('is_adjustment')->default(false);
            $table->string('user_name');
            $table->unsignedBigInteger('bill_id')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->index('bill_id', null, 'hash');
            $table->index(['client_id', 'tx_date']);
            $table->index(['client_id', 'customer_id']);
            $table->index(['client_id', 'tx_year_month']);

            $table->foreign('bill_id')->references('id')->on('bills');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('debit')->default(0);
            $table->decimal('credit')->default(0);
            $table->string('dr_id')->nullable();
            $table->string('cr_id')->nullable();
            $table->unsignedBigInteger('journal_id');
            $table->unsignedBigInteger('service_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->unsignedBigInteger('promotion_id')->nullable();
            $table->unsignedBigInteger('tax_rule_id')->nullable();
            $table->timestamps();

            $table->index('dr_id', null, 'hash');
            $table->index('cr_id', null, 'hash');
            $table->index('journal_id', null, 'hash');
            $table->index('service_id', null, 'hash');
            $table->index('product_id', null, 'hash');
            $table->index('employee_id', null, 'hash');
            $table->index('discount_id', null, 'hash');
            $table->index('promotion_id', null, 'hash');
            $table->index('tax_rule_id', null, 'hash');

            $table->foreign('dr_id')->references('id')->on('coa_level_3');
            $table->foreign('cr_id')->references('id')->on('coa_level_3');
            $table->foreign('journal_id')->references('id')->on('journals');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('discount_id')->references('id')->on('discounts');
            $table->foreign('promotion_id')->references('id')->on('promotions');
            $table->foreign('tax_rule_id')->references('id')->on('tax_rules');
        });
        Schema::create('customer_arrears', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('received_amount');
            $table->decimal('receivable_amount');
            $table->boolean('is_adjustment')->default(false);
            $table->unsignedBigInteger('journal_id');
            $table->unsignedBigInteger('bill_id');
            $table->unsignedBigInteger('customer_id');
            $table->timestamps();

            $table->index('customer_id', null, 'hash');
            $table->index('bill_id', null, 'hash');

            $table->foreign('journal_id')->references('id')->on('journals');
            $table->foreign('bill_id')->references('id')->on('bills');
            $table->foreign('customer_id')->references('id')->on('customers');
        });
        Schema::create('closed_months', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('year_month');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->unique(['client_id', 'year_month']);

            $table->index(['client_id', 'year_month']);

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('client_id')->references('id')->on('clients');
        });
        Schema::create('expenses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('description');
            $table->boolean('active')->default(true);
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
            $table->unsignedBigInteger('journal_id');
            $table->timestamps();

            $table->foreign('expense_id')->references('id')->on('expenses');
            $table->foreign('journal_id')->references('id')->on('journals');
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
            $table->unsignedBigInteger('date_type_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('date_type_id')->references('id')->on('date_types');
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
            $table->unsignedBigInteger('date_type_id');
            $table->unsignedBigInteger('client_id');
            $table->timestamps();

            $table->foreign('date_type_id')->references('id')->on('date_types');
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
        Schema::dropIfExists('closed_months');
        Schema::dropIfExists('customer_arrears');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('journals');
        Schema::dropIfExists('promotion_customer');
        Schema::dropIfExists('promotion_coupon_uses');
        Schema::dropIfExists('promotion_coupons');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('product_stock_item_statuses');
        Schema::dropIfExists('product_stock_items');
        Schema::dropIfExists('product_stocks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_groups');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('coa_level_3');
        Schema::dropIfExists('coa_level_2');
        Schema::dropIfExists('coa_level_1');
        Schema::dropIfExists('customer_identities');
        Schema::dropIfExists('customer_profiles');
        Schema::dropIfExists('customer_payments');
        Schema::dropIfExists('booking_statuses');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('bill_refunds');
        Schema::dropIfExists('bills');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('customer_groups');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('logins');
        Schema::dropIfExists('employee_service');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('education_levels');
        Schema::dropIfExists('designations');
        Schema::dropIfExists('salary_bonuses');
        Schema::dropIfExists('salary_increments');
        Schema::dropIfExists('salary_deductions');
        Schema::dropIfExists('salary_allowances');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('leaves');
        Schema::dropIfExists('date_types');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tax_calculations');
        Schema::dropIfExists('tax_rates');
        Schema::dropIfExists('tax_rules');
        Schema::dropIfExists('tax_classes');
        Schema::dropIfExists('income_sources');
        Schema::dropIfExists('service_groups');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('core_config_data');
        Schema::dropIfExists('core_config');
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('promotion_statuses');
        Schema::dropIfExists('marital_statuses');
        Schema::dropIfExists('discount_types');
        Schema::dropIfExists('booking_states');
        Schema::dropIfExists('payment_statuses');
    }
};
