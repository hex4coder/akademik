<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Major;
use App\Models\Semester;
use Carbon\CarbonImmutable;
use Database\Seeders\AcademicCalendarSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MajorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedGenerateTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_kalender_akademik_membuat_tiga_tahun_ajaran_dan_enam_semester_secara_idempoten(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::create(2026, 12, 28));

        try {
            $this->seed(AcademicCalendarSeeder::class);
            $this->seed(AcademicCalendarSeeder::class);

            $this->assertDatabaseCount('academic_years', 3);
            $this->assertDatabaseCount('semesters', 6);
            $this->assertDatabaseHas('academic_years', [
                'name' => '2026/2027',
                'start_date' => '2026-07-13',
                'end_date' => '2027-06-25',
                'is_active' => true,
            ]);
            $this->assertDatabaseHas('academic_years', ['name' => '2027/2028']);
            $this->assertDatabaseHas('academic_years', ['name' => '2028/2029']);

            $activeYear = AcademicYear::active();
            $this->assertNotNull($activeYear);
            $this->assertSame('2026/2027', $activeYear->name);
            $this->assertDatabaseHas('semesters', [
                'academic_year_id' => $activeYear->id,
                'name' => 'Ganjil',
                'start_date' => '2026-07-13',
                'end_date' => '2026-12-18',
                'is_active' => true,
            ]);
            $this->assertSame(1, Semester::query()->where('is_active', true)->count());
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_seeder_jurusan_membuat_tujuh_jurusan_default_tanpa_menimpa_yang_sudah_ada(): void
    {
        Major::query()->create([
            'code' => 'TJKT',
            'name' => 'Teknik Jaringan Komputer',
        ]);

        $this->seed(MajorSeeder::class);
        $this->seed(MajorSeeder::class);

        $this->assertDatabaseCount('majors', 7);
        $this->assertDatabaseHas('majors', ['code' => 'TO', 'name' => 'Teknik Otomotif']);
        $this->assertDatabaseHas('majors', ['code' => 'BSN', 'name' => 'Busana']);
        $this->assertDatabaseHas('majors', ['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer']);
        $this->assertDatabaseHas('majors', ['code' => 'MPLB', 'name' => 'Manajemen Perkantoran dan Layanan Bisnis']);
        $this->assertDatabaseHas('majors', ['code' => 'AKL', 'name' => 'Akuntansi dan Keuangan Lembaga']);
        $this->assertDatabaseHas('majors', ['code' => 'DKV', 'name' => 'Desain Komunikasi Visual']);
        $this->assertDatabaseHas('majors', ['code' => 'TSM', 'name' => 'Teknik Sepeda Motor']);
    }

    public function test_database_seeder_menyertakan_kalender_akademik_dan_jurusan_generate(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::create(2026, 12, 28));

        try {
            $this->seed(DatabaseSeeder::class);

            $this->assertDatabaseCount('academic_years', 3);
            $this->assertDatabaseCount('semesters', 6);
            $this->assertDatabaseCount('majors', 7);
            $this->assertDatabaseHas('academic_years', ['name' => '2026/2027', 'is_active' => true]);
            $this->assertDatabaseHas('semesters', ['name' => 'Ganjil', 'is_active' => true]);
            $this->assertDatabaseHas('users', ['email' => 'admin@example.com']);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }
}
