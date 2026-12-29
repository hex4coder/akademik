<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Actions\ResetDataAction;
use App\Filament\Imports\TeacherImporter;
use App\Filament\Resources\Teachers\TeacherResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListTeachers extends ListRecords
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResetDataAction::make()
                ->authorize('deleteAny', static::$resource::getModel()),
            ImportAction::make()
                ->importer(TeacherImporter::class)
                ->label('Import Guru')
                ->visible(fn (): bool => auth()->user()?->can('Create:Teacher') ?? false),
            CreateAction::make(),
        ];
    }
}
