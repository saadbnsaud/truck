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
    Schema::create('trip_expenses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
        $table->foreignId('expense_type_id')->nullable()->constrained('expense_types')->nullOnDelete();
        $table->string('description');
        $table->decimal('amount', 10, 2);
        $table->date('expense_date');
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
        Schema::dropIfExists('trip_expenses');
    }
};
