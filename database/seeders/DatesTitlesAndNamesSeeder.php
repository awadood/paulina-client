<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DateType;
use App\Models\Department;
use App\Models\Discount;
use App\Models\EducationLevel;
use App\Models\EmployeeDesignation;
use App\Models\Expense;
use App\Models\Leave;
use App\Models\LegalDate;
use App\Models\MarketingDate;
use App\Models\SalaryAllowance;
use App\Models\SalaryBonus;
use App\Models\SalaryDeduction;
use App\Models\SalaryIncrement;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Class DatesTitlesAndNamesSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class DatesTitlesAndNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (env('APP_ENV') !== 'production') {
            LegalDate::truncate();
            MarketingDate::truncate();
            DateType::truncate();

            Department::truncate();
            EmployeeDesignation::truncate();
            EducationLevel::truncate();
            Leave::truncate();
            SalaryAllowance::truncate();
            SalaryBonus::truncate();
            SalaryDeduction::truncate();
            SalaryIncrement::truncate();
            Discount::truncate();
            Expense::truncate();

            DateType::insert([
                ['title' => 'ABC Hearing Date', 'client_id' => 1],
                ['title' => 'Rent Date', 'client_id' => 1],
                ['title' => 'Vacation Start Date', 'client_id' => 1],
                ['title' => 'Vacation End Date', 'client_id' => 1],
            ]);

            LegalDate::create([
                'date' => Carbon::now()->addDays(15),
                'description' => 'description is here',
                'notify_before_days' => 5,
                'date_type_id' => 1,
                'client_id' => 1,
            ]);
            MarketingDate::create([
                'date' => Carbon::now()->addDays(15),
                'description' => 'description is here',
                'notify_before_days' => 5,
                'date_type_id' => 1,
                'client_id' => 1,
            ]);

            // Titles

            Department::insert([
                ['title' => 'Salon', 'client_id' => 1],
                ['title' => 'Spa', 'client_id' => 1]
            ]);
            EducationLevel::insert([
                ['title' => 'Secondary', 'priority' => 1],
                ['title' => 'High School', 'priority' => 2],
                ['title' => 'Diploma', 'priority' => 3],
                ['title' => 'Graduate', 'priority' => 4],
                ['title' => 'Post Graduate', 'priority' => 5]
            ]);
            EmployeeDesignation::insert(
                ['title' => 'Hair Stylist', 'client_id' => 1],
                ['title' => 'Makeup Artist', 'client_id' => 1]
            );
            Leave::create(['title' => 'Leave', 'allowed_leaves' => 3, 'client_id' => 1]);
            SalaryAllowance::create(['title' => 'SalaryAllowance', 'client_id' => 1]);
            SalaryBonus::create(['title' => 'SalaryBonus', 'client_id' => 1]);
            SalaryDeduction::create(['title' => 'SalaryDeduction', 'gratuity' => false, 'client_id' => 1]);
            SalaryIncrement::create(['title' => 'SalaryIncrement', 'client_id' => 1]);
            Expense::create([
                'name' => 'Maintenance Expense',
                'description' => 'description goes here',
                'client_id' => 1
            ]);
            Discount::create([
                'name' => 'General Discount',
                'amount' => 5,
                'discount_type_code' => 'PERCENTAGE',
                'client_id' => 1,
            ]);
        }
    }
}
