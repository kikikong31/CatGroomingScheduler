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
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        $table->foreignId('pet_id')->constrained()->onDelete('cascade');  
        $table->foreignId('grooming_service_id')->constrained();          
        $table->foreignId('staff_id')->nullable()->constrained('staff');  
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
