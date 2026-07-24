<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * اجازه ثبت چند رکورد «علائم حیاتی» برای یک نوبت.
 * محدودیت unique روی appointment_id حذف و به index معمولی تبدیل می‌شود
 * تا بتوان در زمان‌های مختلف (مثلاً قبل و بعد از ویزیت) ثبت کرد.
 */
return new class extends Migration {
    public function up(): void
    {
        // MySQL اجازه نمی‌دهد ایندکسی که در یک foreign key استفاده شده مستقیماً حذف شود؛
        // ابتدا FK را دراپ می‌کنیم، ایندکس را تغییر می‌دهیم و سپس FK را دوباره می‌سازیم.
        Schema::table('vital_signs', function (Blueprint $table) {
            $table->dropForeign(['appointment_id']);
        });

        Schema::table('vital_signs', function (Blueprint $table) {
            // دراپ صریح unique (FK قبلاً حذف شد، پس ایمن است)
            $table->dropUnique('vital_signs_appointment_id_unique');
        });

        Schema::table('vital_signs', function (Blueprint $table) {
            $table->foreign('appointment_id')
                ->references('id')
                ->on('appointments')
                ->cascadeOnDelete();

            $table->index('appointment_id');
        });
    }

    public function down(): void
    {
        Schema::table('vital_signs', function (Blueprint $table) {
            $table->dropForeign(['appointment_id']);
        });

        Schema::table('vital_signs', function (Blueprint $table) {
            $table->dropIndex(['appointment_id']);
        });

        Schema::table('vital_signs', function (Blueprint $table) {
            // در صورت برگشت، اگر چند رکورد برای یک نوبت وجود داشت، unique شکست می‌خورد.
            $table->unique('appointment_id', 'vital_signs_appointment_id_unique');
            $table->foreign('appointment_id')
                ->references('id')
                ->on('appointments')
                ->cascadeOnDelete();
        });
    }
};
