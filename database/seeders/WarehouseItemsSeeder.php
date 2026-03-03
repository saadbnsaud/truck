<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WarehouseItem;

class WarehouseItemsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'زيت محرك', 'unit' => 'لتر', 'quantity' => 500, 'unit_price' => 20, 'category' => 'زيوت'],
            ['name' => 'فلتر زيت', 'unit' => 'حبة', 'quantity' => 200, 'unit_price' => 15, 'category' => 'فلتر'],
            ['name' => 'إطارات', 'unit' => 'حبة', 'quantity' => 50, 'unit_price' => 400, 'category' => 'كفر'],
            ['name' => 'فرامل', 'unit' => 'حبة', 'quantity' => 100, 'unit_price' => 120, 'category' => 'فرامل'],
            ['name' => 'بطاريات', 'unit' => 'حبة', 'quantity' => 40, 'unit_price' => 350, 'category' => 'بطاريات'],
        ];

        foreach ($items as $item) {
            WarehouseItem::create($item);
        }
    }
}
