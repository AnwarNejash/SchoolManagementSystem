<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->string('academic_year', 20);
            $table->string('semester', 20)->default('semester_1');
            $table->string('day_of_week', 10);
            $table->time('starts_at');
            $table->time('ends_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['course_id', 'student_id', 'academic_year', 'semester', 'day_of_week', 'starts_at'], 'schedule_unique_slot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
