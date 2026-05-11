<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Acme Pvt Ltd', 'address' => 'Mumbai, Maharashtra', 'gst_number' => '27ABCDE1234F1Z5'],
            ['name' => 'NextGen Ventures', 'address' => 'Bengaluru, Karnataka', 'gst_number' => '29AAACN4567Q1Z2'],
            ['name' => 'BlueSky Media', 'address' => 'Delhi, India', 'gst_number' => null],
            ['name' => 'Orion Tech Labs', 'address' => 'Pune, Maharashtra', 'gst_number' => '27AAECO7788L1Z1'],
            ['name' => 'Riviera Retail', 'address' => 'Ahmedabad, Gujarat', 'gst_number' => null],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(['name' => $client['name']], $client);
        }
    }
}
