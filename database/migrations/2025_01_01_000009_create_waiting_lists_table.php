<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('waiting_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $table->date('preferred_date');
            $table->unsignedTinyInteger('priority')->default(5); // 1=بالاترین
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();

            $table->index(['doctor_profile_id', 'preferred_date', 'priority']);
        });
    }

    public function down(): void { Schema::dropIfExists('waiting_lists'); }
};
