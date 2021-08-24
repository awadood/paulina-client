<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

/**
 * Class PackageSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Package::truncate();

        Package::create([
            'name' => 'Trial Version',
            'duration' => 15,
            'modified_by' => 1,
        ]);
    }
}
