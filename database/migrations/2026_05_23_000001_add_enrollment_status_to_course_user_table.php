<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_user', function (Blueprint $table) {
            $table->enum('enrollment_status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('academic_year');
            $table->text('notes')->nullable()->after('enrollment_status');
            $table->timestamp('approved_at')->nullable()->after('notes');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('course_user', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['enrollment_status', 'notes', 'approved_at', 'approved_by']);
        });
    }
};
