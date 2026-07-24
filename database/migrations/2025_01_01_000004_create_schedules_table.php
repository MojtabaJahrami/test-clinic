<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 0=شنبه ... 6=جمعه (کانونشن داخلی)
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('slot_duration')->default(15); // دقیقه
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['doctor_profile_id', 'day_of_week', 'is_active']);
        });
    }

    public function down(): void { Schema::dropIfExists('schedules'); }
};
