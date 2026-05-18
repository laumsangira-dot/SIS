<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('program_id')->nullable()->after('department_id')->constrained()->nullOnDelete();
            $table->foreignId('lecturer_id')->nullable()->after('program_id')->constrained('users')->nullOnDelete();
            $table->tinyInteger('semester')->default(1)->after('credits');
            $table->tinyInteger('year_of_study')->default(1)->after('semester');
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn(['score', 'max_score']);
            $table->decimal('ca_score', 5, 2)->default(0)->after('type');
            $table->decimal('exam_score', 5, 2)->default(0)->after('ca_score');
            $table->decimal('total_score', 5, 2)->storedAs('ca_score + exam_score')->after('exam_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn(['total_score', 'exam_score', 'ca_score']);
            $table->decimal('score', 5, 2)->default(0);
            $table->decimal('max_score', 5, 2)->default(100);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['program_id']);
            $table->dropForeign(['lecturer_id']);
            $table->dropColumn(['program_id', 'lecturer_id', 'semester', 'year_of_study']);
        });
    }
};
