<?php

use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Marks\MarkResource;
use App\Filament\Resources\Rooms\RoomResource;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('teacher shield permissions allow room mark and event resources to appear', function () {
    $teacherRole = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);

    foreach (['ViewAny:Room', 'ViewAny:Mark', 'ViewAny:Event'] as $permissionName) {
        $teacherRole->givePermissionTo(Permission::firstOrCreate([
            'name' => $permissionName,
            'guard_name' => 'web',
        ]));
    }

    $teacher = User::factory()->create();
    $teacher->assignRole($teacherRole);

    $this->actingAs($teacher);

    expect(RoomResource::canViewAny())->toBeTrue();
    expect(MarkResource::canViewAny())->toBeTrue();
    expect(EventResource::canViewAny())->toBeTrue();
});

test('student shield permissions allow mark and event resources to appear', function () {
    $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

    foreach (['ViewAny:Mark', 'ViewAny:Event'] as $permissionName) {
        $studentRole->givePermissionTo(Permission::firstOrCreate([
            'name' => $permissionName,
            'guard_name' => 'web',
        ]));
    }

    $student = User::factory()->create();
    $student->assignRole($studentRole);

    $this->actingAs($student);

    expect(MarkResource::canViewAny())->toBeTrue();
    expect(EventResource::canViewAny())->toBeTrue();
});
