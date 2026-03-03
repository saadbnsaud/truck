<?php

namespace App\Models;

  use Illuminate\Database\Eloquent\Model;

class SalaryPeriod extends Model
{
    protected $fillable = ['month', 'status', 'opened_at', 'closed_at'];

    public function salaries()
    {
        return $this->hasMany(Salary::class, 'month', 'month');
    }
}
