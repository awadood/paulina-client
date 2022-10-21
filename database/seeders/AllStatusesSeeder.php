<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BookingPaymentStatus;
use App\Models\BookingStatus;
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

        BookingStatus::truncate();
        BookingStatus::insert([
            ['code' => BookingStatus::SCHEDULED, 'name' => 'Scheduled'],
            ['code' => BookingStatus::ONGOING, 'name' => 'Ongoing'],
            ['code' => BookingStatus::OVERTIME, 'name' => 'OVERTIME'],
            ['code' => BookingStatus::NO_SHOW_UP, 'name' => 'Client Not Shown Up'],
            ['code' => BookingStatus::COMPLETED, 'name' => 'Completed'],
            ['code' => BookingStatus::CANCELED, 'name' => 'Canceled'],
        ]);

        BookingPaymentStatus::truncate();
        BookingPaymentStatus::insert([
            ['code' => BookingPaymentStatus::PAID_CASH, 'name' => 'Paid Cash'],
            ['code' => BookingPaymentStatus::PAID_CREDIT_CARD, 'name' => 'Paid Debit Card'],
            ['code' => BookingPaymentStatus::PAID_DEBIT_CARD, 'name' => 'Paid Credit Card'],
            ['code' => BookingPaymentStatus::PAID_MIXED, 'name' => 'Paid Cash & Span'],
            ['code' => BookingPaymentStatus::UNPAID, 'name' => 'Not Paid Yet'],
            ['code' => BookingPaymentStatus::REFUNDED, 'name' => 'Refunded'],
        ]);

        Attribute::truncate();
        Attribute::insert([
            ['code' => Attribute::TOTAL_BOOKING_SERVICES, 'name' => 'Total Booking Services'],
            ['code' => Attribute::CANCELED_BOOKING_SERVICES, 'name' => 'Canceled Booking Services'],
            ['code' => Attribute::REFUNDED_BOOKING_SERVICES, 'name' => 'Refunded Booking Services'],
            ['code' => Attribute::TOTAL_PURCHASED_PRODUCTS, 'name' => 'Total Purchased Products'],
            ['code' => Attribute::TOTAL_PAYMENT, 'name' => 'Total Payment'],
            ['code' => Attribute::OUTSTANDING_BALANCE, 'name' => 'Outstanding Balance'],
        ]);
    }
}
