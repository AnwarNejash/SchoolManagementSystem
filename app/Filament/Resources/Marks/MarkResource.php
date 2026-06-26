<?php

namespace App\Filament\Resources\Marks;

use App\Filament\Resources\Marks\Pages\CreateMark;
use App\Filament\Resources\Marks\Pages\EditMark;
use App\Filament\Resources\Marks\Pages\ListMarks;
use App\Models\Mark;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MarkResource extends Resource
{
    protected static ?string $model = Mark::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $recordTitleAttribute = 'student_name';

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdminUser() || static::getViewAnyAuthorizationResponse()->allowed();
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdminUser() || static::getDeleteAuthorizationResponse($record)->allowed();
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
            TextInput::make('academic_year')->required()->maxLength(20),
            Select::make('semester')
                ->options([
                    'semester_1' => 'First Semester',
                    'semester_2' => 'Second Semester',
                ])
                ->default('semester_1')
                ->required(),
            TextInput::make('assignment_score')->label('Assignment')->numeric()->minValue(0)->maxValue(100)->default(0)->required(),
            TextInput::make('test_score')->label('Test')->numeric()->minValue(0)->maxValue(100)->default(0)->required(),
            TextInput::make('mid_exam_score')->label('Mid Exam')->numeric()->minValue(0)->maxValue(100)->default(0)->required(),
            TextInput::make('final_exam_score')->label('Final Exam')->numeric()->minValue(0)->maxValue(100)->default(0)->required(),
            TextInput::make('attendance_score')->label('Attendance')->numeric()->minValue(0)->maxValue(100)->default(0)->required(),
            Textarea::make('remarks')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_identifier')->searchable()->sortable(),
                TextColumn::make('student_name')->searchable()->sortable(),
                TextColumn::make('course_code')->searchable(),
                TextColumn::make('course_name')->searchable(),
                TextColumn::make('teacher.name')->searchable()->sortable(),
                TextColumn::make('academic_year')->sortable(),
                TextColumn::make('semester')
                    ->formatStateUsing(fn (string $state): string => $state === 'semester_2' ? 'Second Semester' : 'First Semester')
                    ->sortable(),
                TextColumn::make('assignment_score')->label('Assignment')->sortable(),
                TextColumn::make('test_score')->label('Test')->sortable(),
                TextColumn::make('mid_exam_score')->label('Mid Exam')->sortable(),
                TextColumn::make('final_exam_score')->label('Final Exam')->sortable(),
                TextColumn::make('attendance_score')->label('Attendance')->sortable(),
                TextColumn::make('total_score')->label('Semester Total')->sortable(),
                TextColumn::make('average_score')->label('Average')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMarks::route('/'),
            'create' => CreateMark::route('/create'),
            'edit' => EditMark::route('/{record}/edit'),
        ];
    }
}
