<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_monthly_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade'); // ربط بالسائق
            $table->year('year');       
            $table->timestamp('settled_at')->nullable();  // السنة
            $table->unsignedBigInteger('settled_by')->nullable();
            $table->unsignedTinyInteger('month'); // الشهر (1 إلى 12)
            $table->decimal('allowance', 10, 2)->default(0);
            $table->decimal('fixed_expense', 10, 2)->default(1000); // المصاريف الثابتة (1000 ريال مثلاً)
            $table->decimal('bonus_per_trip', 10, 2)->default(200); // المكافأة لكل رد/رحلة
            $table->integer('total_trips')->default(0);             // عدد الرحلات/الردود في الشهر
            $table->decimal('total_due', 10, 2)->default(0);        // المستحق النهائي (يحسب لاحقاً)
            $table->timestamps();

            $table->unique(['driver_id', 'year', 'month']); // عشان مايتكرر نفس السائق بنفس الشهر
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_monthly_expenses');
    }
};
