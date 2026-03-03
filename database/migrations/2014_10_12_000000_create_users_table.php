<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('civil_registry');
            $table->string('phone');
            $table->string('email')->unique()->nullable(); // ممكن فاضي للسائقين والميكانيكيين
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable(); // ممكن فاضي لمن لا يدخلون النظام
            $table->json('roles_name'); // لتسهيل الاستعلام على الأدوار
            $table->string('status', 10);
            $table->decimal('base_salary', 10, 2)->default(0); // الراتب الشهري
            $table->date('hire_date')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}