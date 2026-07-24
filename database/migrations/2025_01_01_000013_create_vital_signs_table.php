<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('blood_pressure', 12)->nullable(); // "120/80"
            $table->decimal('temperature', 4, 1)->nullable(); // °C
            $table->decimal('weight', 5, 2)->nullable();       // kg
            $table->unsignedSmallInteger('blood_sugar')->nullable(); // mg/dL
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('vital_signs'); }
};
