<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PaymentStatus;
use App\Models\BookingState;
use App\Models\Attribute;
use App\Models\DiscountType;
use App\Models\IncomeSource;
use App\Models\MaritalStatus;
use App\Models\PaymentMethod;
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
            ['code' => IncomeSource::PACKAGE, 'name' => 'Package'],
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

        PaymentMethod::truncate();
        PaymentMethod::insert([
            ['code' => PaymentMethod::CASH, 'name' => 'Cash'],
            ['code' => PaymentMethod::CHEQUE, 'name' => 'Cheque'],
            ['code' => PaymentMethod::CREDIT_CARD, 'name' => 'Credit Card'],
            ['code' => PaymentMethod::DEBIT_CARD, 'name' => 'Debit Card'],
            ['code' => PaymentMethod::JOURNAL_VOUCHER, 'name' => 'Journal Voucher'],
            ['code' => PaymentMethod::TRANSFER, 'name' => 'Online Transfer'],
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

        BookingState::truncate();
        BookingState::insert([
            ['code' => BookingState::SCHEDULED, 'name' => 'Scheduled'],
            ['code' => BookingState::ONGOING, 'name' => 'Ongoing'],
            ['code' => BookingState::OVERTIME, 'name' => 'Overtime'],
            ['code' => BookingState::NO_SHOW_UP, 'name' => 'Client Not Shown Up'],
            ['code' => BookingState::COMPLETED, 'name' => 'Completed'],
            ['code' => BookingState::CANCELED, 'name' => 'Canceled'],
        ]);

        PaymentStatus::truncate();
        PaymentStatus::insert([
            ['code' => PaymentStatus::PAID_CASH, 'name' => 'Paid Cash'],
            ['code' => PaymentStatus::PAID_CREDIT_CARD, 'name' => 'Paid Debit Card'],
            ['code' => PaymentStatus::PAID_DEBIT_CARD, 'name' => 'Paid Credit Card'],
            ['code' => PaymentStatus::PAID_MIXED, 'name' => 'Paid Cash & Span'],
            ['code' => PaymentStatus::UNPAID, 'name' => 'Not Paid Yet'],
            ['code' => PaymentStatus::REFUNDED, 'name' => 'Refunded'],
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
