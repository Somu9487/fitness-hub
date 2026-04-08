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
        // Adding the missing column
        $table->string('package_type')->after('trainer_id'); 
    });
}

public function down(): void
{
    Schema::table('trainer_bookings', function (Blueprint $table) {
        $table->dropColumn('package_type');
    });
}
};
