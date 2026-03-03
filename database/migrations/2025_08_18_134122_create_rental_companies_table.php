<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
    Schema::create('rental_companies', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // اسم الشركة
        $table->string('contract_number')->nullable();
        $table->string('contact_person')->nullable(); // شخص التواصل
        $table->string('phone')->nullable(); // رقم الجوال
        $table->string('email')->nullable(); // بريد
        $table->text('address')->nullable(); // العنوان
         $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rental_companies');
    }
};
