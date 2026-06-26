<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id',
        'teacher_id',
        'room_id',
        'academic_year',
        'semester',
        'day_of_week',
        'starts_at',
        'ends_at',
        'notes',
    ];

    protected static function booted(): void
    {
        static::saving(function (Schedule $schedule): void {
            $course = $schedule->course_id ? Course::find($schedule->course_id) : null;

            if ($course) {
                $schedule->teacher_id ??= $course->teacher_id;
                $schedule->room_id ??= $course->room_id;
            }
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
