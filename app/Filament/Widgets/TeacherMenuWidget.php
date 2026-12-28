<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class TeacherMenuWidget extends Widget
{
    protected static string $view = 'filament.widgets.teacher-menu-widget';

    protected int | string | array $columnSpan = 'full';
}
