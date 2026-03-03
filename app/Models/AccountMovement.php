<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
         'amount',
        'account',
        'type',
        'description',
    ];
        protected $casts = [
        'date' => 'date', // يحول تلقائيًا إلى Carbon
    ];
}
