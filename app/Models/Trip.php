<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;
        protected $fillable = [
        'truck_id', 'driver_id', 'start_point', 'end_point', 'company_id',
        'total_amount', 'trip_date','created_by','closed_at',
    ];

    public function truck()
    {
        return $this->belongsTo(Truck::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function company()
{
    return $this->belongsTo(RentalCompany::class, 'company_id');
}

public function expenses()
{
    return $this->hasMany(TripExpense::class);
}

 
public function getTotalExpensesAttribute()
{
    return $this->expenses()->sum('amount');
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}
 

 

}
