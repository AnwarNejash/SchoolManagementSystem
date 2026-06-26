<?php

use App\Filament\Pages\StudentDashboard;
use App\Filament\Pages\TeacherDashboard;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('teacher and student roles can access their own filament dashboards', function () {
    Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($teacher)
        ->get(TeacherDashboard::getUrl())
        ->assertOk()
        ->assertSee('Teacher Role Active');

    $this->actingAs($student)
        ->get(StudentDashboard::getUrl())
        ->assertOk()
        ->assertSee('Student Role Active');
});

test('teacher and student roles cannot access each other dashboard', function () {
    Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($teacher)
        ->get(StudentDashboard::getUrl())
        ->assertForbidden();

    $this->actingAs($student)
        ->get(TeacherDashboard::getUrl())
        ->assertForbidden();
});
