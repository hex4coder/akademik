<?php

namespace App\Filament\Resources;

use App\Models\AcademicYear;
use App\Models\Semester;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ActivePeriodTabs
{
    public static function activeAcademicYear(): ?AcademicYear
    {
        return AcademicYear::active();
    }

    public static function activeSemester(): ?Semester
    {
        return Semester::active();
    }

    /**
     * Tab periode untuk data yang terhubung ke semester melalui relasi Eloquent.
     *
     * @return array<string, Tab>
     */
    public static function forSemester(string $semesterRelation): array
    {
        $semester = self::activeSemester();
        $academicYear = self::activeAcademicYear();
        $tabs = [];

        if ($semester) {
            $tabs['active_semester'] = Tab::make(
                'Semester Aktif — '.$semester->academicYear?->name.' '.$semester->name
            )->modifyQueryUsing(fn (Builder $query): Builder => self::scopeToSemester($query, $semesterRelation, $semester));
        }

        if ($academicYear) {
            $tabs['active_year'] = Tab::make("Tahun Ajaran Aktif — {$academicYear->name}")
                ->modifyQueryUsing(fn (Builder $query): Builder => self::scopeToAcademicYearViaSemester($query, $semesterRelation, $academicYear));
        }

        $tabs['all'] = Tab::make('Semua Data');

        return $tabs;
    }

    /**
     * Tab periode untuk data yang memiliki kolom academic_year_id langsung.
     *
     * @return array<string, Tab>
     */
    public static function forAcademicYearColumn(string $column = 'academic_year_id'): array
    {
        $academicYear = self::activeAcademicYear();

        if (! $academicYear) {
            return [
                'all' => Tab::make('Semua Tahun Ajaran'),
            ];
        }

        return [
            'active_year' => Tab::make("Tahun Ajaran Aktif — {$academicYear->name}")
                ->modifyQueryUsing(fn (Builder $query): Builder => self::scopeToAcademicYearColumn($query, $academicYear, $column)),
            'all' => Tab::make('Semua Tahun Ajaran'),
        ];
    }

    /**
     * Tab periode untuk data yang terhubung ke tahun ajaran melalui relasi Eloquent.
     *
     * @return array<string, Tab>
     */
    public static function forAcademicYearRelation(string $academicYearRelation): array
    {
        $academicYear = self::activeAcademicYear();

        if (! $academicYear) {
            return [
                'all' => Tab::make('Semua Tahun Ajaran'),
            ];
        }

        return [
            'active_year' => Tab::make("Tahun Ajaran Aktif — {$academicYear->name}")
                ->modifyQueryUsing(fn (Builder $query): Builder => self::scopeToAcademicYearRelation($query, $academicYearRelation, $academicYear)),
            'all' => Tab::make('Semua Tahun Ajaran'),
        ];
    }

    public static function scopeToSemester(Builder $query, string $semesterRelation, Semester $semester): Builder
    {
        return $query->whereHas(
            $semesterRelation,
            fn (Builder $query): Builder => $query->whereKey($semester->id)
        );
    }

    public static function scopeToAcademicYearViaSemester(Builder $query, string $semesterRelation, AcademicYear $academicYear): Builder
    {
        return $query->whereHas(
            "{$semesterRelation}.academicYear",
            fn (Builder $query): Builder => $query->whereKey($academicYear->id)
        );
    }

    public static function scopeToAcademicYearColumn(Builder $query, AcademicYear $academicYear, string $column = 'academic_year_id'): Builder
    {
        return $query->where($column, $academicYear->id);
    }

    public static function scopeToAcademicYearRelation(Builder $query, string $academicYearRelation, AcademicYear $academicYear): Builder
    {
        return $query->whereHas(
            $academicYearRelation,
            fn (Builder $query): Builder => $query->whereKey($academicYear->id)
        );
    }
}
