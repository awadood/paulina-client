<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates all the survey/feedback tables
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
        Schema::create('survey_question_types', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
        });
        Schema::create('survey_summary_action_types', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('name');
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
            $table->smallInteger('sequential_order')->default(1);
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
            $table->integer('spa_surveys');
            $table->integer('salon_surveys');
            $table->integer('spa_customer_visits')
                ->comment('must be calculated from invoices or bookings.');
            $table->integer('salon_customer_visits')
                ->comment('must be calculated from invoices or bookings.');
            $table->text('summary')
                ->comment('Summary of either our surveys or third party serveys. '
                    . 'User will provide summary description and count of positve comments.');
            $table->integer('positive_comments');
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
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('survey_question_options');
        Schema::dropIfExists('survey_questions');
        Schema::dropIfExists('surveys');
        Schema::dropIfExists('survey_summary_actions');
        Schema::dropIfExists('survey_summaries');
        Schema::dropIfExists('survey_questionnaires');
        Schema::dropIfExists('survey_question_types');
        Schema::dropIfExists('survey_summary_action_types');
    }
};
