<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Rental_CompanySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rental_companies')->insert([
            [
                'name' => 'شركة الأفق الدولية',
                'contract_number' => 'CN-001',
                'contact_person' => 'أحمد العلي',
                'phone' => '0501234567',
                'notes' => 'شركة رائدة في المجال التقني',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'مؤسسة النور التجارية',
                'contract_number' => 'CN-002',
                'contact_person' => 'سارة محمد',
                'phone' => '0507654321',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'شركة حلول المستقبل',
                'contract_number' => 'CN-003',
                'contact_person' => 'فهد القحطاني',
                'phone' => '0555555555',
                'notes' => 'متخصصة في البرمجيات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'الشركة السعودية للخدمات',
                'contract_number' => 'CN-004',
                'contact_person' => 'ريم عبدالله',
                'phone' => '0544444444',
                'notes' => 'لديها عدة فروع',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'شركة التقنية الحديثة',
                'contract_number' => 'CN-005',
                'contact_person' => 'ماجد السبيعي',
                'phone' => '0533333333',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
