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
        Schema::table('trainer_bookings', function (Blueprint $table) {
            // This makes the existing 'time' column allow NULL values
            $table->time('time')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainer_bookings', function (Blueprint $table) {
            // This reverts it back to being required (NOT NULL)
            $table->time('time')->nullable(false)->change();
        });
    }
};