<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ClientBranch;
use App\Models\ProductStock;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Class ClientSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (env('APP_ENV') !== 'production') {
            ClientBranch::truncate();
            Client::truncate();
            ProductStock::truncate();

            Client::create([
                'name' => 'Client Dev',
                'contact_person' => 'Client',
                'contact_number' => '923001234567',
                'package_expiry' => Carbon::now(),
                'package_id' => 1,
                'user_id' => 3,
            ]);

            ClientBranch::create([
                'name' => 'Client Breanch Dev',
                'office' => 'Client',
                'street' => 'street',
                'postcode' => '10016',
                'city' => 'New York',
                'country_code' => 'US',
                'phone_number' => '923001234567',
                'active' => 1,
                'client_id' => 1,
            ]);

            Client::create([
                'name' => 'Client Dev2',
                'contact_person' => 'Client',
                'contact_number' => '923001234567',
                'package_expiry' => Carbon::now(),
                'package_id' => 1,
                'user_id' => 5,
            ]);

            ProductStock::create(['title' => 'Default', 'client_id' => 1]);
            ProductStock::create(['title' => 'Default', 'client_id' => 2]);
        }
    }
}
