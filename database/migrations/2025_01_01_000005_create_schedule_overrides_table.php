<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedule_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->boolean('is_available')->default(false); // false=تعطیل، true=شیفت اضافه
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->unsignedSmallInteger('slot_duration')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->unique(['doctor_profile_id', 'date']);
        });
    }

    public function down(): void { Schema::dropIfExists('schedule_overrides'); }
};
