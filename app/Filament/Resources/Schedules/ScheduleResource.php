<?php

namespace App\Filament\Resources\Schedules;

use App\Filament\Resources\Schedules\Pages\CreateSchedule;
use App\Filament\Resources\Schedules\Pages\EditSchedule;
use App\Filament\Resources\Schedules\Pages\ListSchedules;
use App\Models\Schedule;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'day_of_week';

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return ($user?->isAdminUser() || $user?->isTeacher() || $user?->isStudent()) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdminUser() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->isAdminUser() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdminUser() ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->isTeacher()) {
            return $query->where('teacher_id', $user->teacher?->id);
        }

        if ($user?->isStudent()) {
            return $query->where('student_id', $user->student?->id);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('course_id')
                ->relationship('course', 'name')
                ->searchable()
                ->preload()
                ->live()
                ->required(),
            Select::make('student_id')
                ->options(fn (Get $get): array => blank($get('course_id'))
                    ? []
                    : Student::query()
                        ->whereHas('courses', fn ($courses) => $courses->whereKey($get('course_id')))
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                ->searchable()
                ->preload()
                ->required(),
            Select::make('teacher_id')->relationship('teacher', 'name')->searchable()->preload(),
            Select::make('room_id')->relationship('room', 'name')->searchable()->preload(),
            TextInput::make('academic_year')->default(date('Y'))->required()->maxLength(20),
            Select::make('semester')
                ->options([
                    'semester_1' => 'First Semester',
                    'semester_2' => 'Second Semester',
                ])
                ->default('semester_1')
                ->required(),
            Select::make('day_of_week')
                ->options([
                    'Monday' => 'Monday',
                    'Tuesday' => 'Tuesday',
                    'Wednesday' => 'Wednesday',
                    'Thursday' => 'Thursday',
                    'Friday' => 'Friday',
                    'Saturday' => 'Saturday',
                    'Sunday' => 'Sunday',
                ])
                ->required(),
            TimePicker::make('starts_at')->seconds(false)->required(),
            TimePicker::make('ends_at')->seconds(false)->required(),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('course.course_code')->label('Code')->searchable()->sortable(),
                TextColumn::make('course.name')->label('Course')->searchable()->sortable(),
                TextColumn::make('student.name')->label('Student')->searchable()->sortable(),
                TextColumn::make('teacher.name')->label('Teacher')->searchable()->sortable(),
                TextColumn::make('room.name')->label('Room')->searchable()->sortable(),
                TextColumn::make('day_of_week')->label('Day')->searchable()->sortable(),
                TextColumn::make('starts_at')->label('Start')->time()->sortable(),
                TextColumn::make('ends_at')->label('End')->time()->sortable(),
                TextColumn::make('semester')
                    ->formatStateUsing(fn (string $state): string => $state === 'semester_2' ? 'Second Semester' : 'First Semester')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('course_id')->label('Course')->relationship('course', 'name'),
                SelectFilter::make('student_id')->label('Student')->relationship('student', 'name'),
                SelectFilter::make('teacher_id')->label('Teacher')->relationship('teacher', 'name'),
                SelectFilter::make('room_id')->label('Room')->relationship('room', 'name'),
                SelectFilter::make('day_of_week')->label('Day')->options([
                    'Monday' => 'Monday',
                    'Tuesday' => 'Tuesday',
                    'Wednesday' => 'Wednesday',
                    'Thursday' => 'Thursday',
                    'Friday' => 'Friday',
                    'Saturday' => 'Saturday',
                    'Sunday' => 'Sunday',
                ]),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchedules::route('/'),
            'create' => CreateSchedule::route('/create'),
            'edit' => EditSchedule::route('/{record}/edit'),
        ];
    }
}
