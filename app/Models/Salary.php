<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'user_id',
        'salary_period_id',
        'amount',
        'status',
        'paid_at',
        'payment_method',
        'payment_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function salaryPeriod()
{
    return $this->belongsTo(\App\Models\SalaryPeriod::class);
}

}

