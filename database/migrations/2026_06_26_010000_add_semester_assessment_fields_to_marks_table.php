<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marks', function (Blueprint $table): void {
            $table->dropUnique('marks_student_identifier_course_code_academic_year_unique');

            $table->string('semester')->default('semester_1')->after('academic_year');
            $table->unsignedTinyInteger('assignment_score')->default(0)->after('semester');
            $table->unsignedTinyInteger('test_score')->default(0)->after('assignment_score');
            $table->unsignedTinyInteger('mid_exam_score')->default(0)->after('test_score');
            $table->unsignedTinyInteger('final_exam_score')->default(0)->after('mid_exam_score');
            $table->unsignedTinyInteger('attendance_score')->default(0)->after('final_exam_score');
            $table->decimal('average_score', 5, 2)->default(0)->after('attendance_score');

            $table->unique(['student_identifier', 'course_code', 'academic_year', 'semester'], 'marks_student_course_year_semester_unique');
        });
    }

    public function down(): void
    {
        Schema::table('marks', function (Blueprint $table): void {
            $table->dropUnique('marks_student_course_year_semester_unique');
            $table->dropColumn([
                'semester',
                'assignment_score',
                'test_score',
                'mid_exam_score',
                'final_exam_score',
                'attendance_score',
                'average_score',
            ]);
            $table->unique(['student_identifier', 'course_code', 'academic_year']);
        });
    }
};
