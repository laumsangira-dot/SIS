<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('phone')->nullable();
            $table->date('dob')->nullable();
            
            // Student specific
            $table->string('student_id_number')->nullable()->unique();
            $table->integer('admission_year')->nullable();
            $table->integer('current_year')->nullable();
            $table->integer('current_semester')->nullable();
            
            // Staff specific
            $table->string('staff_id_number')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['department_id']);
            $table->dropForeign(['program_id']);
            $table->dropColumn([
                'role_id', 'department_id', 'program_id',
                'first_name', 'last_name', 'middle_name', 'phone', 'dob',
                'student_id_number', 'admission_year', 'current_year', 'current_semester',
                'staff_id_number'
            ]);
        });
    }
};
