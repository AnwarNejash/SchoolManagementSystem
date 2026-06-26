<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Mark;
use App\Models\Course;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class StudentDashboard extends Page
{
    protected string $view = 'filament.pages.student-dashboard';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Student Dashboard';

    protected static ?string $title = 'Student Dashboard';

    protected static ?int $navigationSort = -1;

    public static function canAccess(): bool
    {
        return auth()->user()?->isStudent() ?? false;
    }

    public function marks()
    {
        return Mark::query()
            ->where('student_id', auth()->user()->student?->id)
            ->orderByDesc('academic_year')
            ->orderBy('course_name')
            ->orderBy('semester')
            ->get();
    }

    public function reportCards()
    {
        return $this->marks()
            ->groupBy(fn (Mark $mark): string => $mark->academic_year.'|'.$mark->course_id)
            ->map(function ($marks) {
                $firstSemester = $marks->firstWhere('semester', 'semester_1');
                $secondSemester = $marks->firstWhere('semester', 'semester_2');
                $averages = $marks->pluck('average_score')->filter(fn ($score) => $score !== null);

                return [
                    'course' => $marks->first()->course_name,
                    'course_code' => $marks->first()->course_code,
                    'academic_year' => $marks->first()->academic_year,
                    'first_semester' => $firstSemester,
                'second_semester' => $secondSemester,
                'year_total' => $marks->sum('total_score'),
                'year_average' => $averages->isNotEmpty() ? round((float) $averages->avg(), 2) : null,
            ];
            })
            ->values();
    }

    public function courses()
    {
        return Course::query()
            ->whereHas('students', fn ($students) => $students->whereKey(auth()->user()->student?->id))
            ->with('teacher')
            ->orderBy('name')
            ->get();
    }

    public function events()
    {
        return Event::query()
            ->where('is_published', true)
            ->orderBy('starts_at')
            ->limit(6)
            ->get();
    }

    public function stats(): array
    {
        $studentId = auth()->user()->student?->id;

        return [
            'courses' => Course::whereHas('students', fn ($students) => $students->whereKey($studentId))->count(),
            'marks' => Mark::where('student_id', $studentId)->count(),
            'average' => round((float) Mark::where('student_id', $studentId)->avg('average_score'), 1),
            'events' => Event::where('is_published', true)->count(),
        ];
    }
}
