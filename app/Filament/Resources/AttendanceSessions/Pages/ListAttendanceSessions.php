<?php

namespace App\Filament\Resources\AttendanceSessions\Pages;

use App\Filament\Resources\ActivePeriodTabs;
use App\Filament\Resources\AttendanceSessions\AttendanceSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListAttendanceSessions extends ListRecords
{
    protected static string $resource = AttendanceSessionResource::class;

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
        return ActivePeriodTabs::forSemester('schedule.teachingAssignment.semester');
    }
}
