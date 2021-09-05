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
        DiscountType::create(['code' => DiscountType::FIXED, 'name' => 'Fixed']);
        DiscountType::create(['code' => DiscountType::PERCENTAGE, 'name' => 'Percentage']);
        DiscountType::create(['code' => DiscountType::NEW_PRICE, 'name' => 'New Price']);

        IncomeSource::truncate();
        IncomeSource::create(['code' => IncomeSource::SALON, 'name' => 'Salon']);
        IncomeSource::create(['code' => IncomeSource::SPA, 'name' => 'Spa']);
        IncomeSource::create(['code' => IncomeSource::PRODUCT, 'name' => 'Product']);

        MaritalStatus::truncate();
        MaritalStatus::create(['code' => MaritalStatus::DIVORCED, 'name' => 'Divorced']);
        MaritalStatus::create(['code' => MaritalStatus::MARRIED, 'name' => 'Married']);
        MaritalStatus::create(['code' => MaritalStatus::SEPARATED, 'name' => 'Separated']);
        MaritalStatus::create(['code' => MaritalStatus::SINGLE, 'name' => 'Single']);
        MaritalStatus::create(['code' => MaritalStatus::UNDISCLOSED, 'name' => 'Undisclosed']);

        PromotionStatus::truncate();
        PromotionStatus::create(['code' => PromotionStatus::SCHEDULED, 'name' => 'Scheduled']);
        PromotionStatus::create(['code' => PromotionStatus::ONGOING, 'name' => 'Ongoing']);
        PromotionStatus::create(['code' => PromotionStatus::COMPLETED, 'name' => 'Completed']);
        PromotionStatus::create(['code' => PromotionStatus::CANCELED, 'name' => 'Canceled']);

        PaymentOption::truncate();
        PaymentOption::create(['code' => PaymentOption::CASH, 'name' => 'Cash']);
        PaymentOption::create(['code' => PaymentOption::CHEQUE, 'name' => 'Cheque']);
        PaymentOption::create(['code' => PaymentOption::CREDIT_CARD, 'name' => 'Credit Card']);
        PaymentOption::create(['code' => PaymentOption::DEBIT_CARD, 'name' => 'Debit Card']);
        PaymentOption::create(['code' => PaymentOption::JV_TRANSACTION, 'name' => 'Journal Voucher']);

        SurveyQuestionType::truncate();
        SurveyQuestionType::create(['code' => SurveyQuestionType::MULTIPLE_CHOICE, 'name' => 'Multiple Choice']);
        SurveyQuestionType::create(['code' => SurveyQuestionType::SINGLE_CHOICE, 'name' => 'Single Choice']);
        SurveyQuestionType::create(['code' => SurveyQuestionType::TEXT, 'name' => 'Text']);

        SurveySummaryActionType::truncate();
        SurveySummaryActionType::create(['code' => SurveySummaryActionType::COMPLAINT, 'name' => 'Complaint']);
        SurveySummaryActionType::create(['code' => SurveySummaryActionType::SUGGESTION, 'name' => 'Suggestion']);
        SurveySummaryActionType::create(['code' => SurveySummaryActionType::POSITIVE_COMMENT, 'name' => 'Positive Comment']);

        AppointmentStatus::truncate();
        AppointmentStatus::create(['code' => AppointmentStatus::SCHEDULED, 'name' => 'Scheduled']);
        AppointmentStatus::create(['code' => AppointmentStatus::ONGOING, 'name' => 'Ongoing']);
        AppointmentStatus::create(['code' => AppointmentStatus::CLIENT_NOT_APPEARED, 'name' => 'Client Not Appeared']);
        AppointmentStatus::create(['code' => AppointmentStatus::COMPLETED, 'name' => 'Completed']);
        AppointmentStatus::create(['code' => AppointmentStatus::CANCELED, 'name' => 'Canceled']);

        AppointmentPaymentStatus::truncate();
        AppointmentPaymentStatus::create(['code' => AppointmentPaymentStatus::PAID_CASH, 'name' => 'Paid Cash']);
        AppointmentPaymentStatus::create(['code' => AppointmentPaymentStatus::PAID_CREDIT_CARD, 'name' => 'Paid Debit Card']);
        AppointmentPaymentStatus::create(['code' => AppointmentPaymentStatus::PAID_DEBIT_CARD, 'name' => 'Paid Credit Card']);
        AppointmentPaymentStatus::create(['code' => AppointmentPaymentStatus::UNPAID, 'name' => 'Not Paid Yet']);
        AppointmentPaymentStatus::create(['code' => AppointmentPaymentStatus::REFUNDED, 'name' => 'Refunded']);

        Attribute::truncate();
        Attribute::create(['code' => Attribute::TOTAL_APPOINTMENT_SERVICES, 'name' => 'Total Appointment Services']);
        Attribute::create(['code' => Attribute::CANCELED_APPOINTMENT_SERVICES, 'name' => 'Canceled Appointment Services']);
        Attribute::create(['code' => Attribute::REFUNDED_APPOINTMENT_SERVICES, 'name' => 'Refunded Appointment Services']);
        Attribute::create(['code' => Attribute::TOTAL_PURCHASED_PRODUCTS, 'name' => 'Total Purchased Products']);
        Attribute::create(['code' => Attribute::TOTAL_PAYMENT, 'name' => 'Total Payment']);
        Attribute::create(['code' => Attribute::OUTSTANDING_BALANCE, 'name' => 'Outstanding Balance']);
    }
}
