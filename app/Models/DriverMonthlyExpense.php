<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverMonthlyExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'year',
        'month',
        'allowance',
        'fixed_expense',
        'bonus_per_trip',
        'total_trips',
        'total_due',
        'settled_at',
        'settled_by',
    ];

    // علاقة مع السائق
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
