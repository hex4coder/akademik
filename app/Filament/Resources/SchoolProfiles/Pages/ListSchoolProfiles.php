<?php

namespace App\Filament\Resources\SchoolProfiles\Pages;

use App\Filament\Actions\GenerateSchoolProfileAction;
use App\Filament\Actions\ResetDataAction;
use App\Filament\Resources\SchoolProfiles\SchoolProfileResource;
use App\Models\SchoolProfile;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchoolProfiles extends ListRecords
{
    protected static string $resource = SchoolProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResetDataAction::make()
                ->authorize('deleteAny', static::$resource::getModel()),
            GenerateSchoolProfileAction::make()
                ->authorize(fn (): bool => auth()->user()?->can('Create:SchoolProfile') ?? false),
            CreateAction::make()
                ->visible(fn (): bool => ! SchoolProfile::exists()),
        ];
    }
}
