<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create memberships table from scratch if not exists
        if (!Schema::hasTable('memberships')) {
            Schema::create('memberships', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('member_id');
                $table->unsignedBigInteger('plan_id');
                $table->date('start_date');
                $table->date('end_date');
                $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
                $table->timestamps();
            });
            return;
        }

        // Table exists — add missing columns
        Schema::table('memberships', function (Blueprint $table) {
            if (!Schema::hasColumn('memberships', 'plan_id')) {
                $table->unsignedBigInteger('plan_id')->nullable()->after('member_id');
            }
            if (!Schema::hasColumn('memberships', 'member_id')) {
                $table->unsignedBigInteger('member_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('memberships', 'start_date')) {
                $table->date('start_date')->nullable();
            }
            if (!Schema::hasColumn('memberships', 'end_date')) {
                $table->date('end_date')->nullable();
            }
            if (!Schema::hasColumn('memberships', 'status')) {
                $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};