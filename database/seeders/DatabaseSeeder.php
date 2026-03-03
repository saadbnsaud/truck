<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
      $this->call(PermissionTableSeeder::class);
      $this->call(CreateAdminUserSeeder::class);
      $this->call(TrucksSeeder::class);
      $this->call(DriversSeeder::class);
      $this->call(WarehouseItemsSeeder::class);
      $this->call(WarehouseTransactionsSeeder::class);
      $this->call(ExpenseTypeSeeder::class);
      $this->call(Rental_CompanySeeder::class);

 
      
 

 
     

   
     // $this->call(UserSeeder::class);
 






    }
}
