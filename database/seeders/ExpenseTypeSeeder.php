<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseType;

class ExpenseTypeSeeder extends Seeder
{
    public function run()
    {
        $types = [
            'كفرات',
            'زيت',
            'ديزل',
            'قطع غيار',
            'بطارية',
            'صيانة عامة',
            'غسيل',
            'مواقف',
            'رسوم طريق',
            'أخرى'
        ];

        foreach ($types as $type) {
            ExpenseType::create(['name' => $type]);
        }
    }
}
