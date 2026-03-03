<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    public function run()
    {
        // صلاحيات مقترحة
        $permissions = [
            'manage users',
            'view orders',
            'create orders',
            'update orders',
            'print invoice',
            'update status',
        ];

        // إنشاء الصلاحيات
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 1. admin
$admin = User::create([
    'name' => 'saad',
    'civil_registry' => '0555912995',
    'phone' => '0555912995',
    'email' => 'saad@gmail.com',
    'password' => bcrypt('0555912995'),
    'roles_name' => ['admin'],
    'Status' => 'مفعل',
    'base_salary' => 12000.00,
]);
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleAdmin->syncPermissions(Permission::all());
        $admin->assignRole($roleAdmin->name);

        // 2. مندوب
        $mandoub = User::create([
            'name' => 'mandoub1',
            'civil_registry' => '1234567890',
            'phone' => '0500000001',
            'email' => 'mandoub1@gmail.com',
            'password' => bcrypt('123456'),
            'roles_name' => ['mandoub'],
            'Status' => 'مفعل',
            'base_salary' => 3000,
        ]);
        $roleMandoub = Role::firstOrCreate(['name' => 'mandoub']);
        $roleMandoub->syncPermissions([
            'create orders',
            'view orders',
            'print invoice',
        ]);
        $mandoub->assignRole($roleMandoub->name);

        // 3. سائق
        $driver = User::create([
            'name' => 'driver1',
            'civil_registry' => '2233445566',
            'phone' => '0500000002',
            'email' => 'driver1@gmail.com',
            'password' => bcrypt('123456'),
            'roles_name' => ['driver'],
            'Status' => 'مفعل',
            'base_salary' => 1500,
        ]);
        $roleDriver = Role::firstOrCreate(['name' => 'driver']);
        $roleDriver->syncPermissions(['view orders']);
        $driver->assignRole($roleDriver->name);

        // 4. ميكانيكي
        $mechanic = User::create([
            'name' => 'mechanic1',
            'civil_registry' => '9988776655',
            'phone' => '0500000003',
            'email' => 'mechanic1@gmail.com',
            'password' => bcrypt('123456'),
            'roles_name' => ['mechanic'],
            'Status' => 'مفعل',
            'base_salary' => 2000,
        ]);
        $roleMechanic = Role::firstOrCreate(['name' => 'mechanic']);
        $roleMechanic->syncPermissions(['view orders', 'update status']);
        $mechanic->assignRole($roleMechanic->name);
    }
}
