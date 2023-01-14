<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CoreConfig;
use Illuminate\Database\Seeder;

/**
 * Class CoreConfigSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class CoreConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CoreConfig::truncate();

        $data = [
            [
                'code' => 'CURRENCY',
                'label' => 'Currency',
                'default_value' => 'USD',
                'required_by_client' => true,
                'active' => true,
                'notes' => 'The currency, the client deals with.',
            ],
            [
                'code' => 'FISCAL_YEAR_START_MONTH',
                'label' => 'First month of fiscal year',
                'default_value' => '07',
                'required_by_client' => true,
                'active' => true,
                'notes' => 'need for yearly accounting reports',
            ],
            [
                'code' => 'MONTH_CLOSING_DATE',
                'label' => 'Date of monthly accounts closing',
                'default_value' => '25',
                'required_by_client' => true,
                'active' => true,
                'notes' => 'need for monthly accounts closing',
            ],
            [
                'code' => 'TIME_SLOT_LENGTH',
                'label' => 'Duration of time slot',
                'default_value' => '15',
                'required_by_client' => true,
                'active' => true,
                'notes' => 'The duration of time slot in minutes on bookings agenda',
            ],
            [
                'code' => 'TIME_ZONE',
                'label' => 'Time zone of the client',
                'default_value' => 'UTC',
                'required_by_client' => true,
                'active' => true,
                'notes' => 'The timestamps should be saved as per the time zone of client',
            ],
            [
                'code' => 'COLOR_CODE',
                'label' => 'The main color of company of the client',
                'default_value' => '#ff0099',
                'required_by_client' => false,
                'active' => true,
                'notes' => 'Theme color of the application is customizable for every client',
            ],
            [
                'code' => 'CREDIT_CARD_RATE',
                'label' => 'Bank charges of sales on credit card',
                'default_value' => '0.03',
                'required_by_client' => false,
                'active' => true,
                'notes' => 'These are the deduction charges by the bank on each transaction of credit card',
            ],
            [
                'code' => 'DEBIT_CARD_RATE',
                'label' => 'Bank charges of sales on debit card',
                'default_value' => '0.08',
                'required_by_client' => false,
                'active' => true,
                'notes' => 'These are the deduction charges by the bank on each transaction of debit card',
            ],
            [
                'code' => 'GST_RATE',
                'label' => 'GST Rate',
                'default_value' => '17',
                'required_by_client' => false,
                'active' => true,
                'notes' => 'General sales tax rate',
            ],
            [
                'code' => 'VAT_RATE',
                'label' => 'VAT Rate',
                'default_value' => '6',
                'required_by_client' => false,
                'active' => true,
                'notes' => 'Value added tax rate',
            ],
        ];
        CoreConfig::insert($data);
    }
}
