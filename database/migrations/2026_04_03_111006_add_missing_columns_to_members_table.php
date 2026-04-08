<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing columns to members table
        Schema::table('members', function (Blueprint $table) {
            if (!Schema::hasColumn('members', 'member_id')) {
                $table->string('member_id')->unique()->after('id');
            }
            if (!Schema::hasColumn('members', 'phone')) {
                $table->string('phone')->after('email');
            }
            if (!Schema::hasColumn('members', 'dob')) {
                $table->date('dob')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('members', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->default('male')->after('dob');
            }
            if (!Schema::hasColumn('members', 'address')) {
                $table->text('address')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('members', 'emergency_contact')) {
                $table->string('emergency_contact')->nullable()->after('address');
            }
            if (!Schema::hasColumn('members', 'blood_group')) {
                $table->string('blood_group')->nullable()->after('emergency_contact');
            }
            if (!Schema::hasColumn('members', 'photo')) {
                $table->string('photo')->nullable()->after('blood_group');
            }
            if (!Schema::hasColumn('members', 'status')) {
                $table->enum('status', ['active', 'inactive', 'expired'])->default('active')->after('photo');
            }
            if (!Schema::hasColumn('members', 'joined_date')) {
                $table->date('joined_date')->nullable()->after('status');
            }
        });

        // Create membership_plans table if not exists
        if (!Schema::hasTable('membership_plans')) {
            Schema::create('membership_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2);
                $table->integer('duration_days');
                $table->json('features')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Create memberships table if not exists
        if (!Schema::hasTable('memberships')) {
            Schema::create('memberships', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
                $table->foreignId('plan_id')->constrained('membership_plans')->onDelete('cascade');
                $table->date('start_date');
                $table->date('end_date');
                $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
                $table->timestamps();
            });
        }

        // Create payments table if not exists
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_no')->unique();
                $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
                $table->foreignId('membership_id')->nullable()->constrained('memberships')->onDelete('set null');
                $table->decimal('amount', 10, 2);
                $table->decimal('discount', 10, 2)->default(0);
                $table->decimal('paid_amount', 10, 2)->default(0);
                $table->enum('payment_method', ['cash', 'card', 'upi', 'bank_transfer'])->default('cash');
                $table->enum('status', ['paid', 'pending', 'partial', 'cancelled'])->default('pending');
                $table->date('due_date')->nullable();
                $table->date('paid_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // Create attendances table if not exists
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
                $table->datetime('check_in');
                $table->datetime('check_out')->nullable();
                $table->string('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['member_id', 'phone', 'dob', 'gender', 'address',
                                'emergency_contact', 'blood_group', 'photo', 'status', 'joined_date']);
        });
    }
};