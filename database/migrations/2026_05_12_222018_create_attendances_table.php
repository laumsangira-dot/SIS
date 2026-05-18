<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // The student
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete(); // The lecturer
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'excused', 'late']);
            $table->string('remarks')->nullable();
            $table->timestamps();
            
            $table->unique(['course_id', 'user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
