<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates user tables
 * @author Abdul Wadood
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
        Schema::create('user_statuses', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamp('audit_trail_viewed_at')->default(Carbon::now()->subDays(2));
            $table->timestamp('notification_viewed_at')->default(Carbon::now()->subDays(2));
            $table->string('user_status_reason')->nullable();
            $table->string('user_status_code');
            $table->boolean('is_client')->default(false);
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('outlet_id')->nullable();
            $table->timestamps();

            $table->unique('email');

            $table->foreign('user_status_code')->references('code')->on('user_statuses');
            $table->foreign('client_id')->references('id')->on('clients');
            $table->foreign('outlet_id')->references('id')->on('client_outlets');
        });

        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('password_resets');
        Schema::dropIfExists('users');
        Schema::dropIfExists('user_statuses');
    }
};
