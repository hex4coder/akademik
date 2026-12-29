<?php

namespace App\Filament\Resources\AssignmentScores\Pages;

use App\Filament\Resources\ActivePeriodTabs;
use App\Filament\Resources\AssignmentScores\AssignmentScoreResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListAssignmentScores extends ListRecords
{
    protected static string $resource = AssignmentScoreResource::class;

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
        return ActivePeriodTabs::forSemester('assignment.teachingAssignment.semester');
    }
}
