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

        CoreConfig::create([
            'code' => 'CURRENCY',
            'label' => 'Currency',
            'default_value' => 'USD',
            'required_by_client' => true,
            'active' => true,
            'notes' => 'The currency, the client deals with.',
        ]);
        CoreConfig::create([
            'code' => 'FISCAL_YEAR_START_MONTH',
            'label' => 'First month of fiscal year',
            'default_value' => '07',
            'required_by_client' => true,
            'active' => true,
            'notes' => 'need for yearly accounting reports',
        ]);
        CoreConfig::create([
            'code' => 'MONTH_CLOSING_DATE',
            'label' => 'Date of monthly accounts closing',
            'default_value' => '25',
            'required_by_client' => true,
            'active' => true,
            'notes' => 'need for monthly accounts closing',
        ]);
        CoreConfig::create([
            'code' => 'TIME_SLOT_LENGTH',
            'label' => 'Duration of time slot',
            'default_value' => '15',
            'required_by_client' => true,
            'active' => true,
            'notes' => 'The duration of time slot in minutes on appointments agenda',
        ]);
        CoreConfig::create([
            'code' => 'TIME_ZONE',
            'label' => 'Time zone of the client',
            'default_value' => 'UTC',
            'required_by_client' => true,
            'active' => true,
            'notes' => 'The timestamps should be saved as per the time zone of client',
        ]);
        CoreConfig::create([
            'code' => 'COLOR_CODE',
            'label' => 'The main color of company of the client',
            'default_value' => 'pink',
            'required_by_client' => false,
            'active' => true,
            'notes' => 'Theme color of the application is customizable for every client',
        ]);
        CoreConfig::create([
            'code' => 'CREDIT_CARD_RATE',
            'label' => 'Bank charges of sales on credit card',
            'default_value' => '0',
            'required_by_client' => false,
            'active' => true,
            'notes' => 'These are the deduction charges by the bank on each transaction of credit card',
        ]);
        CoreConfig::create([
            'code' => 'DEBIT_CARD_RATE',
            'label' => 'Bank charges of sales on debit card',
            'default_value' => '0',
            'required_by_client' => false,
            'active' => true,
            'notes' => 'These are the deduction charges by the bank on each transaction of debit card',
        ]);
        CoreConfig::create([
            'code' => 'GST_RATE',
            'label' => 'GST Rate',
            'default_value' => '0',
            'required_by_client' => false,
            'active' => true,
            'notes' => 'General sales tax rate',
        ]);
        CoreConfig::create([
            'code' => 'VAT_RATE',
            'label' => 'VAT Rate',
            'default_value' => '0',
            'required_by_client' => false,
            'active' => true,
            'notes' => 'Value added tax rate',
        ]);
    }
}
