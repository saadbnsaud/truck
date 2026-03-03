<?php

namespace App\Models;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $table = 'user_details';

    protected $fillable = [

        'user_id',
        'phone',
        'pin_code',
        'address'
    ];


        // علاقة مع المستخدمين في القسم
        public function users()
        {
            return $this->morphMany(User::class, 'entity');
        }
}
