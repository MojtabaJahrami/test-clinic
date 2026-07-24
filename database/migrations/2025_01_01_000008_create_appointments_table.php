<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recurring_pattern_id')->nullable()->constrained()->nullOnDelete();

            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status', 20)->default('pending');

            $table->text('notes')->nullable();          // یادداشت بیمار/منشی
            $table->text('medical_notes')->nullable();   // یادداشت پزشک (محرمانه)

            // رزرو مهمان
            $table->string('guest_name')->nullable();
            $table->string('guest_mobile', 15)->nullable();

            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            // ایندکس حیاتی برای تشخیص تداخل و کوئری‌های روزانه
            $table->index(['doctor_profile_id', 'appointment_date', 'status']);
            $table->index(['patient_profile_id', 'appointment_date']);
        });
    }

    public function down(): void { Schema::dropIfExists('appointments'); }
};
