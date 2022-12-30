<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ClientOutlet;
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
            ClientOutlet::truncate();
            Client::truncate();
            ProductStock::truncate();

            Client::insert([
                [
                    'name' => 'Client Dev 1',
                    'contact_person' => 'Client1',
                    'contact_number' => '923001234567',
                    'package_expiry' => Carbon::now(),
                    'package_id' => 1,
                ], [
                    'name' => 'Client Dev 2',
                    'contact_person' => 'Client2',
                    'contact_number' => '923001234567',
                    'package_expiry' => Carbon::now(),
                    'package_id' => 1,
                ]
            ]);

            ClientOutlet::create([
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

            ProductStock::insert([
                ['title' => 'Default', 'client_id' => 1],
                ['title' => 'Default', 'client_id' => 2],
            ]);
        }
    }
}
