<?php

namespace App\Filament\Resources\SchoolClasses\Pages;

use App\Filament\Actions\ResetDataAction;
use App\Filament\Imports\SchoolClassImporter;
use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListSchoolClasses extends ListRecords
{
    protected static string $resource = SchoolClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResetDataAction::make()
                ->authorize('deleteAny', static::$resource::getModel()),
            ImportAction::make()
                ->importer(SchoolClassImporter::class)
                ->label('Import Kelas')
                ->visible(fn (): bool => auth()->user()?->can('Create:SchoolClass') ?? false),
            CreateAction::make(),
        ];
    }
}
