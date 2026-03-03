<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Driver;

class DriversSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [
            ['name' => 'أحمد', 'phone' => '0501234567', 'license_number' => 'A123456'],
            ['name' => 'محمد', 'phone' => '0507654321', 'license_number' => 'B987654'],
            ['name' => 'سعيد', 'phone' => '0501122334', 'license_number' => 'C112233'],
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }
    }
}
