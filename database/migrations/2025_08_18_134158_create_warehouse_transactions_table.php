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
        Schema::create('warehouse_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('warehouse_items')->onDelete('cascade');
            $table->foreignId('truck_id')->nullable()->constrained('trucks')->onDelete('set null');
            $table->enum('transaction_type', ['in', 'out', 'adjustment']); // in=إضافة, out=صرف, adjustment=تعديل
            $table->decimal('quantity', 10, 2);
            $table->enum('source', ['warehouse', 'external'])->default('warehouse');
            $table->string('invoice_number')->nullable();
            $table->date('date');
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
        Schema::dropIfExists('warehouse_transactions');
    }
};
