<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Students', Student::count()),
            Stat::make('Teachers', Teacher::count()),
            Stat::make('Courses', Course::count()),
            Stat::make('Enrollments', Course::withCount('students')->get()->sum('students_count')),
            Stat::make('Submitted Marks', Mark::count()),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()?->isAdminUser() ?? false;
    }
}
