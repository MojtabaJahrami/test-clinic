<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile', 15)->unique()->after('name');
            $table->string('national_code', 10)->nullable()->unique()->after('mobile');
            $table->string('role', 20)->default('patient')->after('national_code');
            $table->string('avatar_path')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('avatar_path');

            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mobile', 'national_code', 'role', 'avatar_path', 'is_active']);
        });
    }
};
