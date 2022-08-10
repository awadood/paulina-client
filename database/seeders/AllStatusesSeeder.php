<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AppointmentPaymentStatus;
use App\Models\AppointmentStatus;
use App\Models\Attribute;
use App\Models\DiscountType;
use App\Models\IncomeSource;
use App\Models\MaritalStatus;
use App\Models\PaymentOption;
use App\Models\PromotionStatus;
use App\Models\SurveyQuestionType;
use App\Models\SurveySummaryActionType;
use Illuminate\Database\Seeder;

/**
 * Class AllStatusesSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class AllStatusesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DiscountType::truncate();
        DiscountType::insert([
            ['code' => DiscountType::FIXED, 'name' => 'Fixed'],
            ['code' => DiscountType::PERCENTAGE, 'name' => 'Percentage'],
            ['code' => DiscountType::NEW_PRICE, 'name' => 'New Price'],
        ]);

        IncomeSource::truncate();
        IncomeSource::insert([
            ['code' => IncomeSource::SALON, 'name' => 'Salon'],
            ['code' => IncomeSource::SPA, 'name' => 'Spa'],
            ['code' => IncomeSource::PRODUCT, 'name' => 'Product'],
        ]);

        MaritalStatus::truncate();
        MaritalStatus::insert([
            ['code' => MaritalStatus::DIVORCED, 'name' => 'Divorced'],
            ['code' => MaritalStatus::MARRIED, 'name' => 'Married'],
            ['code' => MaritalStatus::SEPARATED, 'name' => 'Separated'],
            ['code' => MaritalStatus::SINGLE, 'name' => 'Single'],
            ['code' => MaritalStatus::UNDISCLOSED, 'name' => 'Undisclosed'],
        ]);

        PromotionStatus::truncate();
        PromotionStatus::insert([
            ['code' => PromotionStatus::SCHEDULED, 'name' => 'Scheduled'],
            ['code' => PromotionStatus::ONGOING, 'name' => 'Ongoing'],
            ['code' => PromotionStatus::COMPLETED, 'name' => 'Completed'],
            ['code' => PromotionStatus::CANCELED, 'name' => 'Canceled'],
        ]);

        PaymentOption::truncate();
        PaymentOption::insert([
            ['code' => PaymentOption::CASH, 'name' => 'Cash'],
            ['code' => PaymentOption::CHEQUE, 'name' => 'Cheque'],
            ['code' => PaymentOption::CREDIT_CARD, 'name' => 'Credit Card'],
            ['code' => PaymentOption::DEBIT_CARD, 'name' => 'Debit Card'],
            ['code' => PaymentOption::JV_TRANSACTION, 'name' => 'Journal Voucher'],
        ]);

        SurveyQuestionType::truncate();
        SurveyQuestionType::insert([
            ['code' => SurveyQuestionType::MULTIPLE_CHOICE, 'name' => 'Multiple Choice'],
            ['code' => SurveyQuestionType::SINGLE_CHOICE, 'name' => 'Single Choice'],
            ['code' => SurveyQuestionType::TEXT, 'name' => 'Text'],
        ]);

        SurveySummaryActionType::truncate();
        SurveySummaryActionType::insert([
            ['code' => SurveySummaryActionType::COMPLAINT, 'name' => 'Complaint'],
            ['code' => SurveySummaryActionType::SUGGESTION, 'name' => 'Suggestion'],
            ['code' => SurveySummaryActionType::POSITIVE_COMMENT, 'name' => 'Positive Comment'],
        ]);

        AppointmentStatus::truncate();
        AppointmentStatus::insert([
            ['code' => AppointmentStatus::SCHEDULED, 'name' => 'Scheduled'],
            ['code' => AppointmentStatus::ONGOING, 'name' => 'Ongoing'],
            ['code' => AppointmentStatus::CLIENT_NOT_APPEARED, 'name' => 'Client Not Appeared'],
            ['code' => AppointmentStatus::COMPLETED, 'name' => 'Completed'],
            ['code' => AppointmentStatus::CANCELED, 'name' => 'Canceled'],
        ]);

        AppointmentPaymentStatus::truncate();
        AppointmentPaymentStatus::insert([
            ['code' => AppointmentPaymentStatus::PAID_CASH, 'name' => 'Paid Cash'],
            ['code' => AppointmentPaymentStatus::PAID_CREDIT_CARD, 'name' => 'Paid Debit Card'],
            ['code' => AppointmentPaymentStatus::PAID_DEBIT_CARD, 'name' => 'Paid Credit Card'],
            ['code' => AppointmentPaymentStatus::UNPAID, 'name' => 'Not Paid Yet'],
            ['code' => AppointmentPaymentStatus::REFUNDED, 'name' => 'Refunded'],
        ]);

        Attribute::truncate();
        Attribute::insert([
            ['code' => Attribute::TOTAL_APPOINTMENT_SERVICES, 'name' => 'Total Appointment Services'],
            ['code' => Attribute::CANCELED_APPOINTMENT_SERVICES, 'name' => 'Canceled Appointment Services'],
            ['code' => Attribute::REFUNDED_APPOINTMENT_SERVICES, 'name' => 'Refunded Appointment Services'],
            ['code' => Attribute::TOTAL_PURCHASED_PRODUCTS, 'name' => 'Total Purchased Products'],
            ['code' => Attribute::TOTAL_PAYMENT, 'name' => 'Total Payment'],
            ['code' => Attribute::OUTSTANDING_BALANCE, 'name' => 'Outstanding Balance'],
        ]);
    }
}
