<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('student_id')->nullable()->unique()->after('phone');
            $table->string('grade')->nullable()->after('student_id');
            $table->foreignId('parent_id')->nullable()->constrained('users')->nullOnDelete()->after('grade');
            $table->json('preferences')->nullable()->after('remember_token');
            $table->boolean('is_active')->default(true)->after('preferences');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['phone', 'student_id', 'grade', 'parent_id', 'preferences', 'is_active', 'last_login_at']);
        });
    }
};
