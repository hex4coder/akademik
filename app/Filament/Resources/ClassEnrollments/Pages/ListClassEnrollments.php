<?php

namespace App\Filament\Resources\ClassEnrollments\Pages;

use App\Filament\Resources\ActivePeriodTabs;
use App\Filament\Resources\ClassEnrollments\ClassEnrollmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListClassEnrollments extends ListRecords
{
    protected static string $resource = ClassEnrollmentResource::class;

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
        $activeYear = ActivePeriodTabs::activeAcademicYear();

        if (! $activeYear) {
            return [
                'all' => Tab::make('Semua Tahun Ajaran'),
            ];
        }

        return [
            'active_year' => Tab::make("Tahun Ajaran Aktif — {$activeYear->name}")
                ->modifyQueryUsing(fn (Builder $query): Builder => ActivePeriodTabs::scopeToAcademicYearColumn($query, $activeYear)),
            'active' => Tab::make('Penempatan Aktif')
                ->modifyQueryUsing(fn (Builder $query): Builder => ActivePeriodTabs::scopeToAcademicYearColumn($query, $activeYear)
                    ->where('status', 'active')),
            'inactive' => Tab::make('Riwayat Nonaktif')
                ->modifyQueryUsing(fn (Builder $query): Builder => ActivePeriodTabs::scopeToAcademicYearColumn($query, $activeYear)
                    ->where('status', '!=', 'active')),
            'all' => Tab::make('Semua Tahun Ajaran'),
        ];
    }
}
