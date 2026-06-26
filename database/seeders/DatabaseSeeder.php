<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Admin', 'Teacher', 'Student', 'admin', 'teacher', 'student'] as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $superAdmin = User::whereIn('email', ['admin12@mail.com'])->first();

        $superAdmin = User::updateOrCreate([
            'id' => $superAdmin?->id,
        ], [
            'name' => 'Super Admin',
            'email' => 'admin12@mail.com',
            'password' => Hash::make('Mulis@12345'),
        ]);

        $superAdmin->assignRole($superAdminRole);
    }
}
