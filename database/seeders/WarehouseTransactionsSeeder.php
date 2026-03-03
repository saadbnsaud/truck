<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WarehouseTransaction;
use App\Models\WarehouseItem;
use App\Models\Truck;
use Carbon\Carbon;

class WarehouseTransactionsSeeder extends Seeder
{
    public function run(): void
    {
        $items = WarehouseItem::all();
        $trucks = Truck::all();

        foreach ($items as $item) {
            // حركة دخول (in)
            WarehouseTransaction::create([
                'item_id' => $item->id,
                'truck_id' => null,
                'transaction_type' => 'in',
                'quantity' => rand(10, 50),
                'source' => 'external',
                'invoice_number' => 'INV-' . rand(1000, 9999),
                'date' => Carbon::now()->subDays(rand(1, 10)),
            ]);

            // حركة صرف (out)
            $truck = $trucks->random();
            WarehouseTransaction::create([
                'item_id' => $item->id,
                'truck_id' => $truck->id,
                'transaction_type' => 'out',
                'quantity' => rand(1, 20),
                'source' => 'warehouse',
                'invoice_number' => null,
                'date' => Carbon::now()->subDays(rand(1, 5)),
            ]);
        }
    }
}
