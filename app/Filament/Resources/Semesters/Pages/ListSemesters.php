<?php

namespace App\Filament\Resources\Semesters\Pages;

use App\Filament\Actions\GenerateAcademicCalendarAction;
use App\Filament\Actions\ResetDataAction;
use App\Filament\Resources\Semesters\SemesterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSemesters extends ListRecords
{
    protected static string $resource = SemesterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResetDataAction::make()
                ->authorize('deleteAny', static::$resource::getModel()),
            GenerateAcademicCalendarAction::make()
                ->authorize('create', static::$resource::getModel()),
            CreateAction::make(),
        ];
    }
}
