<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained()->restrictOnDelete();
            $table->string('medical_license_number')->unique();
            $table->unsignedBigInteger('visit_fee')->default(0); // ریال
            $table->text('bio')->nullable();
            $table->decimal('average_rating', 3, 2)->default(0); // کش نظرات
            $table->unsignedInteger('reviews_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['specialty_id', 'is_active']);
        });
    }

    public function down(): void { Schema::dropIfExists('doctor_profiles'); }
};
