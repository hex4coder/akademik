<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Actions\ResetDataAction;
use App\Filament\Imports\StudentImporter;
use App\Filament\Resources\Students\StudentResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResetDataAction::make()
                ->authorize('deleteAny', static::$resource::getModel()),
            ImportAction::make()
                ->importer(StudentImporter::class)
                ->label('Import Siswa')
                ->visible(fn (): bool => auth()->user()?->can('Create:Student') ?? false),
            CreateAction::make(),
        ];
    }
}
