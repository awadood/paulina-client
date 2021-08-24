<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AppointmentPaymentStatus;
use App\Models\AppointmentStatus;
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
        DiscountType::create(['code' => 'FIXED', 'name' => 'Fixed']);
        DiscountType::create(['code' => 'PERCENTAGE', 'name' => 'Percentage']);
        DiscountType::create(['code' => 'NEW_PRICE', 'name' => 'New Price']);

        IncomeSource::truncate();
        IncomeSource::create(['code' => 'SALON', 'name' => 'Salon']);
        IncomeSource::create(['code' => 'SPA', 'name' => 'Spa']);
        IncomeSource::create(['code' => 'PRODUCT', 'name' => 'Product']);

        MaritalStatus::truncate();
        MaritalStatus::create(['code' => 'DIVORCED', 'name' => 'Divorced']);
        MaritalStatus::create(['code' => 'MARRIED', 'name' => 'Married']);
        MaritalStatus::create(['code' => 'SEPARATED', 'name' => 'Separated']);
        MaritalStatus::create(['code' => 'SINGLE', 'name' => 'Single']);
        MaritalStatus::create(['code' => 'UNDISCLOSED', 'name' => 'Undisclosed']);

        PromotionStatus::truncate();
        PromotionStatus::create(['code' => 'SCHEDULED', 'name' => 'Scheduled']);
        PromotionStatus::create(['code' => 'ONGOING', 'name' => 'Ongoing']);
        PromotionStatus::create(['code' => 'COMPLETED', 'name' => 'Completed']);
        PromotionStatus::create(['code' => 'CANCELED', 'name' => 'Canceled']);

        PaymentOption::truncate();
        PaymentOption::create(['code' => 'CASH', 'name' => 'Cash']);
        PaymentOption::create(['code' => 'CHEQUE', 'name' => 'Cheque']);
        PaymentOption::create(['code' => 'CREDIT_CARD', 'name' => 'Credit Card']);
        PaymentOption::create(['code' => 'DEBIT_CARD', 'name' => 'Debit Card']);
        PaymentOption::create(['code' => 'JV_TRANSACTION', 'name' => 'Journal Voucher']);

        SurveyQuestionType::truncate();
        SurveyQuestionType::create(['code' => 'MULTIPLE_CHOICE', 'name' => 'Multiple Choice']);
        SurveyQuestionType::create(['code' => 'SINGLE_CHOICE', 'name' => 'Single Choice']);
        SurveyQuestionType::create(['code' => 'TEXT', 'name' => 'Text']);

        SurveySummaryActionType::truncate();
        SurveySummaryActionType::create(['code' => 'COMPLAINT', 'name' => 'Complaint']);
        SurveySummaryActionType::create(['code' => 'SUGGESTION', 'name' => 'Suggestion']);
        SurveySummaryActionType::create(['code' => 'POSITIVE_COMMENT', 'name' => 'Positive Comment']);

        AppointmentStatus::truncate();
        AppointmentStatus::create(['code' => 'SCHEDULED', 'name' => 'Scheduled']);
        AppointmentStatus::create(['code' => 'ONGOING', 'name' => 'Ongoing']);
        AppointmentStatus::create(['code' => 'CLIENT_NOT_APPEARED', 'name' => 'Client Not Appeared']);
        AppointmentStatus::create(['code' => 'COMPLETED', 'name' => 'Completed']);
        AppointmentStatus::create(['code' => 'CANCELED', 'name' => 'Canceled']);

        AppointmentPaymentStatus::truncate();
        AppointmentPaymentStatus::create(['code' => 'PAID_CASH', 'name' => 'Paid Cash']);
        AppointmentPaymentStatus::create(['code' => 'PAID_CREDIT_CARD', 'name' => 'Paid Debit Card']);
        AppointmentPaymentStatus::create(['code' => 'PAID_DEBIT_CARD', 'name' => 'Paid Credit Card']);
        AppointmentPaymentStatus::create(['code' => 'UNPAID', 'name' => 'Not Paid Yet']);
        AppointmentPaymentStatus::create(['code' => 'REFUNDED', 'name' => 'Refunded']);
    }
}
