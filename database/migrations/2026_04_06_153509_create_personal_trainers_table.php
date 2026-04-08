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
    Schema::create('personal_trainers', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('specialization')->nullable();
        $table->integer('experience')->nullable();
        $table->decimal('price_per_session', 8, 2)->default(0);
        $table->text('bio')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('personal_trainers');
}
};
