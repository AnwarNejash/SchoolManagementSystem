<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'teacher_id',
        'student_identifier',
        'student_name',
        'course_code',
        'course_name',
        'academic_year',
        'semester',
        'assignment_score',
        'test_score',
        'mid_exam_score',
        'final_exam_score',
        'attendance_score',
        'total_score',
        'average_score',
        'score',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'assignment_score' => 'integer',
            'test_score' => 'integer',
            'mid_exam_score' => 'integer',
            'final_exam_score' => 'integer',
            'attendance_score' => 'integer',
            'total_score' => 'integer',
            'average_score' => 'decimal:2',
            'score' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Mark $mark): void {
            $student = $mark->student_id ? Student::find($mark->student_id) : null;
            $course = $mark->course_id ? Course::find($mark->course_id) : null;

            if ($student) {
                $mark->student_identifier = $student->student_id;
                $mark->student_name = $student->name;
            }

            if ($course) {
                $mark->course_code = $course->course_code;
                $mark->course_name = $course->name;
                $mark->teacher_id ??= $course->teacher_id;
            }

            if ($student && $course && ! $course->students()->whereKey($student->id)->exists()) {
                $course->students()->attach($student->id, [
                    'enrolled_at' => now()->toDateString(),
                ]);
            }

            $mark->semester ??= 'semester_1';
            $scores = [
                $mark->assignment_score,
                $mark->test_score,
                $mark->mid_exam_score,
                $mark->final_exam_score,
                $mark->attendance_score,
            ];
            $total = static::calculateTotal($scores);
            $average = static::calculateAverage($scores);

            $mark->total_score = $total;
            $mark->average_score = $average;
            $mark->score = (int) round($average);
        });
    }

    public static function calculateTotal(array $scores): int
    {
        $scores = array_map(fn ($score): int => max(0, min(100, (int) ($score ?? 0))), $scores);

        return array_sum($scores);
    }

    public static function calculateAverage(array $scores): float
    {
        $scores = array_map(fn ($score): int => max(0, min(100, (int) ($score ?? 0))), $scores);

        return round(array_sum($scores) / count($scores), 2);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
