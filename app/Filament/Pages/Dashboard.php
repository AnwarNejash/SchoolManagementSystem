<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Admin Dashboard';

    protected static ?string $title = 'Admin Dashboard';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdminUser() ?? false;
    }

    public function mount(): void
    {
        $user = auth()->user();

        if ($user?->isTeacher()) {
            $this->redirect(TeacherDashboard::getUrl());

            return;
        }

        if ($user?->isStudent()) {
            $this->redirect(StudentDashboard::getUrl());
        }
    }
}
