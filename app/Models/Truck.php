<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    use HasFactory;
        protected $fillable = [
        'plate_number',
        'truck_number',
        'model',
        'year',
        'status',
        'driver_id',
    ];

    public function driver()
{
    return $this->belongsTo(Driver::class);
}

public function trips()
{
    return $this->hasMany(Trip::class);
}


}
