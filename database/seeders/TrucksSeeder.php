<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Truck;
use App\Models\Driver;

class TrucksSeeder extends Seeder
{
    public function run(): void
    {
        $trucks = [
            ['plate_number' => '1234-أ', 'model' => 'Mercedes Actros', 'year' => 2020],
            ['plate_number' => '5678-ب', 'model' => 'Volvo FH16', 'year' => 2019],
            ['plate_number' => '9012-ج', 'model' => 'MAN TGX', 'year' => 2021],
        ];

        $southAsianNames = [
            'محمد خان',
            'عمران علي',
            'عادل حسين',
            'فرحان شيخ',
            'سلمان يوسف',
            'فيصل أنصاري',
            'راجيف باتيل',
            'أمانديب سينغ',
            'رانا كومار',
            'أنيل شارما'
        ];

        foreach ($trucks as $truckData) {
            // اختيار اسم من باكستان أو الهند بشكل عشوائي
            $randomName = $southAsianNames[array_rand($southAsianNames)];

            // إنشاء سائق جديد
            $driver = Driver::create([
                'name' => $randomName,
                'phone' => '05' . rand(10000000, 99999999),
                'license_number' => 'LN' . rand(1000, 9999),
                'status' => 'active'
            ]);

            // إنشاء الشاحنة وربط السائق بها
            Truck::create(array_merge($truckData, ['driver_id' => $driver->id]));
        }
    }
}

