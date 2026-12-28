<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

class TeacherMenuWidget extends Widget
{
    protected static ?int $sort = 0;

    protected string $view = 'filament.widgets.teacher-menu-widget';

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User
            && $user->hasRole('guru')
            && ! $user->hasAnyRole(['admin', 'staf', 'kepala sekolah']);
    }
}
