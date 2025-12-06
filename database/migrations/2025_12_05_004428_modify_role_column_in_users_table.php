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
	DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'manager', 'groomer', 'staff') NOT NULL DEFAULT 'customer'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
	DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'manager', 'groomer') NOT NULL DEFAULT 'customer'");
        });
    }
};
