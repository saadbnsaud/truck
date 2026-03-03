<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalCompany extends Model
{
    use HasFactory;
    protected $fillable = [
    'name',
    'contact_person',
    'phone',
    'email',
    'address',
    'contract_number',
];

 
public function trips()
{
    return $this->hasMany(\App\Models\Trip::class, 'company_id');
}


}
