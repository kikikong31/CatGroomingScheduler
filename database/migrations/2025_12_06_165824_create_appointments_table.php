<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
	$table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // 顾客
        $table->foreignId('pet_id')->constrained()->onDelete('cascade');  // 宠物 (依赖上面的 pets 表)
        $table->foreignId('grooming_service_id')->constrained();          // 服务
        $table->foreignId('staff_id')->nullable()->constrained('staff');  // 员工 (可选)
        $table->dateTime('start_time');
        $table->enum('status', ['booked', 'completed', 'cancelled'])->default('booked');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
