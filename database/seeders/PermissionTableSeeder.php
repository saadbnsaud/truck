<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
class PermissionTableSeeder extends Seeder
{
/**
* Run the database seeds.
*
* @return void
*/
public function run()
{


$permissions = [

    
      

       
                'قائمة المستخدمين',
                'صلاحيات المستخدمين',

               'الرحلات',

                'اضافة مستخدم',
                'تعديل مستخدم',
                'حذف مستخدم',
        
                'عرض صلاحية',
                'اضافة صلاحية',
                'تعديل صلاحية',
                'حذف صلاحية',


        'الملف الشخصي',
        
 
 

];



foreach ($permissions as $permission) {

Permission::create(['name' => $permission]);
}



}






}
