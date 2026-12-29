<?php

namespace App\Filament\Resources\HomeroomAssignments\Pages;

use App\Filament\Resources\ActivePeriodTabs;
use App\Filament\Resources\HomeroomAssignments\HomeroomAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListHomeroomAssignments extends ListRecords
{
    protected static string $resource = HomeroomAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return ActivePeriodTabs::forAcademicYearRelation('schoolClass.academicYear');
    }
}
