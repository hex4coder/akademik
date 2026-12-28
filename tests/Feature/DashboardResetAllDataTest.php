<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardResetAllDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_mereset_seluruh_data_kecuali_user_dan_akses(): void
    {
        $admin = $this->makeUserWithRole('admin', ['ViewAny:Subject']);

        $grade = GradeLevel::query()->create(['name' => 'X']);
        $major = Major::query()->create(['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak']);
        $year = AcademicYear::query()->create([
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);
        SchoolClass::query()->create([
            'academic_year_id' => $year->id,
            'grade_level_id' => $grade->id,
            'major_id' => $major->id,
            'name' => 'X RPL 1',
            'group_number' => 1,
        ]);
        Subject::query()->create(['code' => 'MTK', 'name' => 'Matematika']);
        Student::query()->create(['nis' => '1234567890', 'name' => 'Siswa Uji', 'gender' => 'male', 'status' => 'active']);
        SchoolProfile::query()->create(['name' => 'SMK Contoh', 'npsn' => '12345678', 'address' => 'Jl. Contoh']);

        $this->actingAs($admin);

        Livewire::test(Dashboard::class)
            ->callAction('resetAllData', data: [
                'confirmation' => 'RESET',
            ])
            ->assertNotified()
            ->assertHasNoFormErrors();

        $this->assertDatabaseCount('school_profiles', 0);
        $this->assertDatabaseCount('grade_levels', 0);
        $this->assertDatabaseCount('majors', 0);
        $this->assertDatabaseCount('academic_years', 0);
        $this->assertDatabaseCount('school_classes', 0);
        $this->assertDatabaseCount('subjects', 0);
        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('school_profiles', 0);

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->assertDatabaseHas('permissions', ['name' => 'ViewAny:Subject']);
        $this->assertDatabaseHas('model_has_roles', [
            'model_id' => $admin->id,
            'model_type' => User::class,
        ]);
    }

    public function test_non_admin_tidak_dapat_melihat_aksi_reset_seluruh_data(): void
    {
        $guru = $this->makeUserWithRole('guru');

        $this->actingAs($guru);

        Livewire::test(Dashboard::class)
            ->assertActionHidden('resetAllData');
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
