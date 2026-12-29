<?php

namespace Database\Seeders;

use App\Filament\Actions\GenerateAcademicCalendarAction;
use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Seeder;

class AcademicCalendarSeeder extends Seeder
{
    /**
     * Seed tahun ajaran berjalan serta 2 tahun ke depan beserta semester Ganjil/Genapnya.
     */
    public function run(): void
    {
        GenerateAcademicCalendarAction::generate();

        $activeYear = AcademicYear::query()->where('is_active', true)->first();

        if (! $activeYear) {
            $activeYear = AcademicYear::query()
                ->where('name', GenerateAcademicCalendarAction::currentAcademicYearName())
                ->first();

            if ($activeYear) {
                AcademicYear::query()->where('is_active', true)->update(['is_active' => false]);
                $activeYear->update(['is_active' => true]);
            }
        }

        if ($activeYear === null) {
            return;
        }

        if (! $activeYear->semesters()->where('is_active', true)->exists()) {
            $semester = $activeYear->semesters()->where('name', 'Ganjil')->first();

            if ($semester) {
                Semester::query()->where('is_active', true)->update(['is_active' => false]);
                $semester->update(['is_active' => true]);
            }
        }
    }
}
