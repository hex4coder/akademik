<?php

namespace App\Filament\Resources\AcademicYears\Pages;

use App\Filament\Actions\GenerateAcademicCalendarAction;
use App\Filament\Actions\ResetDataAction;
use App\Filament\Resources\AcademicYears\AcademicYearResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicYears extends ListRecords
{
    protected static string $resource = AcademicYearResource::class;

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
