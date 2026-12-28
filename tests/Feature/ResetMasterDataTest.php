<?php

namespace Tests\Feature;

use App\Filament\Resources\GradeLevels\Pages\ListGradeLevels;
use App\Filament\Resources\Majors\Pages\ListMajors;
use App\Filament\Resources\Subjects\Pages\ListSubjects;
use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ResetMasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_mereset_data_master_tanpa_relasi(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:GradeLevel',
            'DeleteAny:GradeLevel',
        ]);

        GradeLevel::query()->create(['name' => 'X']);
        GradeLevel::query()->create(['name' => 'XI']);

        $this->actingAs($admin);

        Livewire::test(ListGradeLevels::class)
            ->callAction('resetData')
            ->assertNotified();

        $this->assertDatabaseCount('grade_levels', 0);
    }

    public function test_reset_data_gagal_jika_data_masih_dipakai(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Major',
            'DeleteAny:Major',
        ]);

        $major = Major::query()->create([
            'code' => 'RPL',
            'name' => 'Rekayasa Perangkat Lunak',
        ]);
        $grade = GradeLevel::query()->create(['name' => 'X']);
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

        $this->actingAs($admin);

        Livewire::test(ListMajors::class)
            ->callAction('resetData')
            ->assertNotified();

        $this->assertDatabaseCount('majors', 1);
    }

    public function test_user_tanpa_izin_delete_any_tidak_melihat_aksi_reset(): void
    {
        $guru = $this->makeUserWithRole('guru', [
            'ViewAny:Subject',
        ]);

        $this->actingAs($guru);

        Livewire::test(ListSubjects::class)
            ->assertActionHidden('resetData');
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
