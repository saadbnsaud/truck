<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripExpense extends Model
{
    use HasFactory;
protected $fillable = [
    'trip_id',
    'description',
    'amount',
    'expense_date',
    'expense_type_id',
];

    public function trip()
{
    return $this->belongsTo(Trip::class);
}
public function expenseType()
{
    return $this->belongsTo(ExpenseType::class);
}

}
