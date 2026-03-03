<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'item_id', 'truck_id', 'transaction_type', 'quantity',
        'source', 'invoice_number', 'date',
    ];


    public function item()
{
    return $this->belongsTo(\App\Models\WarehouseItem::class, 'item_id');
}

public function truck()
{
    return $this->belongsTo(\App\Models\Truck::class, 'truck_id');
}

}
