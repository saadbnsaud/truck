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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم السائق
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->string('license_number')->nullable(); // رقم الرخصة
            $table->enum('status', ['active', 'inactive'])->default('active'); // الحالة
           // $table->unsignedBigInteger('truck_id')->nullable();
           // $table->foreign('truck_id')->references('id')->on('trucks')->onDelete('set null');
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
        Schema::dropIfExists('drivers');
    }
};
