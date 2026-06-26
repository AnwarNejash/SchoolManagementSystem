<?php

namespace App\Filament\Pages;

use App\Models\Course;
use App\Models\Event;
use App\Models\Mark;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;

class TeacherDashboard extends Page
{
    protected string $view = 'filament.pages.teacher-dashboard';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Teacher Dashboard';

    protected static ?string $title = 'Teacher Dashboard';

    protected static ?int $navigationSort = -1;

    public static function canAccess(): bool
    {
        return auth()->user()?->isTeacher() ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('enterMark')
                ->label('Enter Mark')
                ->form([
                    Select::make('course_id')
                        ->label('Course')
                        ->options(fn (): array => $this->teacherCourses()->pluck('name', 'id')->all())
                        ->searchable()
                        ->live()
                        ->required(),
                    Select::make('student_id')
                        ->label('Student')
                        ->options(fn (Get $get): array => blank($get('course_id'))
                            ? []
                            : Student::query()
                            ->whereHas('courses', fn ($courses) => $courses->whereKey($get('course_id')))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all())
                        ->searchable()
                        ->required(),
                    TextInput::make('academic_year')
                        ->default(date('Y'))
                        ->required()
                        ->maxLength(20),
                    Select::make('semester')
                        ->options([
                            'semester_1' => 'First Semester',
                            'semester_2' => 'Second Semester',
                        ])
                        ->default('semester_1')
                        ->required(),
                    TextInput::make('assignment_score')
                        ->label('Assignment')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0)
                        ->required(),
                    TextInput::make('test_score')
                        ->label('Test')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0)
                        ->required(),
                    TextInput::make('mid_exam_score')
                        ->label('Mid Exam')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0)
                        ->required(),
                    TextInput::make('final_exam_score')
                        ->label('Final Exam')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0)
                        ->required(),
                    TextInput::make('attendance_score')
                        ->label('Attendance')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0)
                        ->required(),
                    Textarea::make('remarks'),
                ])
                ->action(function (array $data): void {
                    $teacher = auth()->user()->teacher;
                    $course = Course::where('id', $data['course_id'])
                        ->where('teacher_id', $teacher?->id)
                        ->firstOrFail();
                    $student = Student::findOrFail($data['student_id']);

                    if (! $course->students()->whereKey($student->id)->exists()) {
                        throw ValidationException::withMessages([
                            'student_id' => 'This student is not assigned to the selected course.',
                        ]);
                    }

                    Mark::updateOrCreate(
                        [
                            'student_identifier' => $student->student_id,
                            'course_code' => $course->course_code,
                            'academic_year' => $data['academic_year'],
                            'semester' => $data['semester'],
                        ],
                        [
                            'student_id' => $student->id,
                            'course_id' => $course->id,
                            'teacher_id' => $teacher->id,
                            'student_name' => $student->name,
                            'course_name' => $course->name,
                            'assignment_score' => $data['assignment_score'],
                            'test_score' => $data['test_score'],
                            'mid_exam_score' => $data['mid_exam_score'],
                            'final_exam_score' => $data['final_exam_score'],
                            'attendance_score' => $data['attendance_score'],
                            'remarks' => $data['remarks'] ?? null,
                        ]
                    );

                    Notification::make()
                        ->title('Mark saved')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function teacherCourses()
    {
        return Course::query()
            ->where('teacher_id', auth()->user()->teacher?->id)
            ->with('room')
            ->withCount('students')
            ->orderBy('name')
            ->get();
    }

    public function recentMarks()
    {
        return Mark::query()
            ->where('teacher_id', auth()->user()->teacher?->id)
            ->latest()
            ->limit(8)
            ->get();
    }

    public function stats(): array
    {
        $teacherId = auth()->user()->teacher?->id;

        return [
            'courses' => Course::where('teacher_id', $teacherId)->count(),
            'students' => Student::whereHas('courses', fn ($courses) => $courses->where('teacher_id', $teacherId))->count(),
            'marks' => Mark::where('teacher_id', $teacherId)->count(),
            'events' => Event::where('is_published', true)->count(),
        ];
    }
}
