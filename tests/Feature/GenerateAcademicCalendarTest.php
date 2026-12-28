<?php

namespace Tests\Feature;

use App\Filament\Resources\AcademicYears\Pages\ListAcademicYears;
use App\Models\AcademicYear;
use App\Models\Semester;
use App\Models\User;
use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GenerateAcademicCalendarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_generate_tahun_ajaran_dan_semester_untuk_tahun_ini_dan_dua_tahun_ke_depan(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::create(2026, 12, 28));

        try {
            $admin = $this->makeUserWithRole('admin', [
                'ViewAny:AcademicYear',
                'Create:AcademicYear',
            ]);

            $this->actingAs($admin);

            Livewire::test(ListAcademicYears::class)
                ->callAction('generateAcademicCalendar')
                ->assertNotified();

            $this->assertDatabaseHas('academic_years', [
                'name' => '2026/2027',
                'start_date' => '2026-07-13',
                'end_date' => '2027-06-25',
            ]);
            $this->assertDatabaseHas('academic_years', [
                'name' => '2027/2028',
                'start_date' => '2027-07-12',
                'end_date' => '2028-06-30',
            ]);
            $this->assertDatabaseHas('academic_years', [
                'name' => '2028/2029',
                'start_date' => '2028-07-10',
                'end_date' => '2029-06-29',
            ]);

            $year2026 = AcademicYear::query()->where('name', '2026/2027')->firstOrFail();
            $this->assertDatabaseHas('semesters', [
                'academic_year_id' => $year2026->id,
                'name' => 'Ganjil',
                'start_date' => '2026-07-13',
                'end_date' => '2026-12-18',
            ]);
            $this->assertDatabaseHas('semesters', [
                'academic_year_id' => $year2026->id,
                'name' => 'Genap',
                'start_date' => '2027-01-04',
                'end_date' => '2027-06-25',
            ]);

            $this->assertDatabaseCount('academic_years', 3);
            $this->assertDatabaseCount('semesters', 6);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_generate_tidak_menduplikasi_data_yang_sudah_ada(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::create(2026, 8, 1));

        try {
            $admin = $this->makeUserWithRole('admin', [
                'ViewAny:AcademicYear',
                'Create:AcademicYear',
            ]);

            $year = AcademicYear::query()->create([
                'name' => '2026/2027',
                'start_date' => '2026-07-13',
                'end_date' => '2027-06-25',
                'is_active' => true,
            ]);

            Semester::query()->create([
                'academic_year_id' => $year->id,
                'name' => 'Ganjil',
                'start_date' => '2026-07-13',
                'end_date' => '2026-12-18',
                'is_active' => false,
            ]);

            $this->actingAs($admin);

            Livewire::test(ListAcademicYears::class)
                ->callAction('generateAcademicCalendar')
                ->assertNotified()
                ->callAction('generateAcademicCalendar')
                ->assertNotified();

            $this->assertDatabaseCount('academic_years', 3);
            $this->assertDatabaseCount('semesters', 6);
            $this->assertTrue((bool) $year->fresh()->is_active);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    public function test_user_tanpa_izin_create_tidak_melihat_aksi_generate(): void
    {
        $guru = $this->makeUserWithRole('guru', [
            'ViewAny:AcademicYear',
        ]);

        $this->actingAs($guru);

        Livewire::test(ListAcademicYears::class)
            ->assertActionHidden('generateAcademicCalendar');
    }

    /**
     * @param  list<string>  $permissions
     */
    private function makeUserWithRole(string $roleName, array $permissions = []): User
    {
        $role = Role::firstOrCreate([
            'name' => $roleName,
            'guard_name' => 'web',
        ]);

        foreach ($permissions as $permission) {
            $permissionModel = Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);

            $role->givePermissionTo($permissionModel);
        }

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
