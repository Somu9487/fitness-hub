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
            /** * We change the column to a string to avoid 'Data truncated' errors.
             * This ensures the column is long enough for 'confirmed' (9 characters).
             */
            $table->string('status')->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainer_bookings', function (Blueprint $table) {
            // Revert back to a smaller limit or your previous settings if necessary
            $table->string('status', 10)->default('pending')->change();
        });
    }
};