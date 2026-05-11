<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'App Development', 'price' => 15000],
            ['name' => 'Web Development', 'price' => 12000],
            ['name' => 'SEO', 'price' => 5000],
            ['name' => 'Digital Marketing', 'price' => 8000],
            ['name' => 'UI/UX Design', 'price' => 7000],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['name' => $service['name']], $service);
        }
    }
}
