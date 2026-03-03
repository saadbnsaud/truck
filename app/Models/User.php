<?php

namespace App\Models;

use App\Models\userDetail;
use App\Models\Department;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
 use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class User extends Authenticatable
{

    use HasRoles;
    use HasApiTokens, HasFactory;


// في fillable (ما نكتب الكاست هناك)
protected $fillable = [
    'name', 
    'email', 
    'phone', 
    'birth_date', 
    'password', 
    'roles_name', 
    'status', 
    'entity_id', 
    'entity_type',
    'civil_registry',
     'base_salary',
];

// في casts (هذا هو المكان الصحيح لكاست JSON)
protected $casts = [
    'email_verified_at' => 'datetime',
    'roles_name' => 'array',
];

 

// تعيد `true` إذا المستخدم يملك الدور admin
public function isAdmin(): bool
{
    return in_array('admin', $this->roles_name ?? []);
}

// خاص بالصلاحيات 
 // Setter لتحديث الحقل تلقائيًا
 public function setRoleNameAttribute($value)
 {
     $this->attributes['roles_name'] = $value;

     // مزامنة الصلاحيات مع جدول model_has_roles
     $this->syncRoles([$value]);
 }

 // Getter لاسترجاع الصلاحية من Spatie
 public function getRoleNameAttribute()
 {
     return $this->roles->pluck('name')->first();
 }



 
     // علاقة مع UserDetail لتفاصيل المستخدم
     public function userDetail()
     {
         return $this->hasOne(UserDetail::class);
     }
 
  
 



    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
 


}
