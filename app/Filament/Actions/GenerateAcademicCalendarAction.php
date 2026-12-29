<?php

namespace App\Filament\Actions;

use App\Models\AcademicYear;
use App\Models\Semester;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class GenerateAcademicCalendarAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'generateAcademicCalendar';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Generate Tahun Ajaran');

        $this->icon('heroicon-o-calendar-days');

        $this->color('primary');

        $this->outlined();

        $this->requiresConfirmation();

        $this->modalIcon('heroicon-o-calendar-days');

        $this->modalHeading('Generate tahun ajaran & semester');

        $this->modalDescription('Membuat data tahun ajaran dan semester (Ganjil & Genap) untuk tahun ajaran berjalan serta 2 tahun ke depan. Acuan default: mulai Senin minggu ke-2 Juli, ganjil berakhir Jumat minggu ke-3 Desember, genap mulai Senin pertama Januari, berakhir Jumat terakhir Juni. Data yang sudah ada tidak diduplikasi.');

        $this->modalSubmitActionLabel('Generate');

        $this->action(function (): void {
            $result = self::generate();
            $startYear = $result['start_year'];
            $endYear = $result['end_year'];

            Notification::make()
                ->success()
                ->title('Kalender akademik berhasil digenerate')
                ->body("{$result['created_years']} tahun ajaran dan {$result['created_semesters']} semester baru ditambahkan (TA {$startYear}/".($startYear + 1)." s.d. {$endYear}/".($endYear + 1).').')
                ->send();
        });
    }

    /**
     * @return array{created_years: int, created_semesters: int, start_year: int, end_year: int}
     */
    public static function generate(): array
    {
        $startYear = self::resolveCurrentAcademicStartYear();
        $createdYears = 0;
        $createdSemesters = 0;

        DB::transaction(function () use ($startYear, &$createdYears, &$createdSemesters): void {
            foreach (range($startYear, $startYear + 2) as $year) {
                $dates = self::datesForAcademicYear($year);

                $academicYear = AcademicYear::query()->withTrashed()->firstOrCreate(
                    ['name' => $year.'/'.($year + 1)],
                    [
                        'start_date' => $dates['year_start'],
                        'end_date' => $dates['year_end'],
                        'is_active' => false,
                    ],
                );

                if ($academicYear->trashed()) {
                    $academicYear->restore();
                }

                if ($academicYear->wasRecentlyCreated) {
                    $createdYears++;
                }

                $semesters = [
                    [
                        'name' => 'Ganjil',
                        'start_date' => $dates['ganjil_start'],
                        'end_date' => $dates['ganjil_end'],
                    ],
                    [
                        'name' => 'Genap',
                        'start_date' => $dates['genap_start'],
                        'end_date' => $dates['genap_end'],
                    ],
                ];

                foreach ($semesters as $semester) {
                    $record = Semester::query()->withTrashed()->firstOrCreate(
                        [
                            'academic_year_id' => $academicYear->id,
                            'name' => $semester['name'],
                        ],
                        [
                            'start_date' => $semester['start_date'],
                            'end_date' => $semester['end_date'],
                            'is_active' => false,
                        ],
                    );

                    if ($record->trashed()) {
                        $record->restore();
                    }

                    if ($record->wasRecentlyCreated) {
                        $createdSemesters++;
                    }
                }
            }
        });

        return [
            'created_years' => $createdYears,
            'created_semesters' => $createdSemesters,
            'start_year' => $startYear,
            'end_year' => $startYear + 2,
        ];
    }

    public static function currentAcademicYearName(): string
    {
        $startYear = self::resolveCurrentAcademicStartYear();

        return $startYear.'/'.($startYear + 1);
    }

    /**
     * @return array{year_start: string, year_end: string, ganjil_start: string, ganjil_end: string, genap_start: string, genap_end: string}
     */
    private static function datesForAcademicYear(int $startYear): array
    {
        $ganjilStart = CarbonImmutable::create($startYear, 7, 1)->nthOfMonth(2, CarbonImmutable::MONDAY);
        $ganjilEnd = CarbonImmutable::create($startYear, 12, 1)->nthOfMonth(3, CarbonImmutable::FRIDAY);
        $genapStart = CarbonImmutable::create($startYear + 1, 1, 1)->nthOfMonth(1, CarbonImmutable::MONDAY);

        if ($genapStart->day === 1) {
            $genapStart = $genapStart->addWeek();
        }
        $genapEnd = CarbonImmutable::create($startYear + 1, 6, 1)->lastOfMonth(CarbonImmutable::FRIDAY);

        return [
            'year_start' => $ganjilStart->toDateString(),
            'year_end' => $genapEnd->toDateString(),
            'ganjil_start' => $ganjilStart->toDateString(),
            'ganjil_end' => $ganjilEnd->toDateString(),
            'genap_start' => $genapStart->toDateString(),
            'genap_end' => $genapEnd->toDateString(),
        ];
    }

    private static function resolveCurrentAcademicStartYear(): int
    {
        $now = CarbonImmutable::now();

        return $now->month >= 7 ? $now->year : $now->year - 1;
    }
}
