<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create clients and packages table
 * @author Abdul Wadood
 */
return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->smallInteger('duration');
            //$table->unsignedBigInteger('modified_by');//TODO I wll not use user_id here. consider admin_users
            $table->timestamps();

            //$table->foreign('modified_by')->references('id')->on('users');
        });
        Schema::create('clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('contact_person');
            $table->string('contact_number');
            $table->timestamp('package_expiry')->useCurrent();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('package_id');
            $table->timestamps();

            $table->foreign('package_id')->references('id')->on('packages');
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
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('client_renewals');
        Schema::dropIfExists('client_branches');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('packages');
    }
};
