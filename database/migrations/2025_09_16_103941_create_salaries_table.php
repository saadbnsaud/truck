<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('salary_period_id')->constrained()->onDelete('cascade'); // ربط مباشر مع salary_periods
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['pending', 'paid'])->default('pending'); // هذا يكفي بدل is_paid
            $table->date('paid_at')->nullable();
            $table->enum('payment_method', ['cash', 'transfer', 'cheque'])->nullable();
            $table->text('payment_note')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'salary_period_id']); // يمنع التكرار لنفس الموظف بنفس الشهر
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('salaries');
    }
};
