<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        // إنشاء 20 مستخدم
        for ($i = 1; $i <= 20; $i++) {
            $phone = '05' . random_int(100000000, 999999999); // رقم جوال عشوائي يبدأ بـ "05"

            User::create([
                'name' => 'مستخدم ' . $i, // اسم عربي
                'civil_registry' => Str::random(10, '0123456789'), // رقم مدني مكون من 10 أرقام
                'email' => 'user' . $i . '@example.com',
                'phone' => $phone, // تعيين رقم الجوال
                'gender' => $i % 2 == 0 ? 'male' : 'female', // توزيع عشوائي للجنس
                'birth_date' => now()->subYears(rand(20, 50))->toDateString(), 
                'roles_name' => $i % 3 == 0 ? 'admin' : 'user', // توزيع عشوائي لدور المستخدم
                'password' => bcrypt($phone), // تعيين كلمة المرور باستخدام رقم الجوال
            ]);
        }
    }
}
