<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('trainer_bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('trainer_id')->constrained('personal_trainers')->cascadeOnDelete();
        $table->foreignId('member_id')->constrained()->cascadeOnDelete();
        $table->date('date');
        $table->string('time');
        $table->enum('status', ['pending','paid','cancelled'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainer_bookings');
    }
};
