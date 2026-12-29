<?php

namespace Tests\Feature;

use App\Filament\Resources\Subjects\Pages\ListSubjects;
use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\MajorSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GenerateSubjectsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_generate_mapel_umum_dan_kejuruan_semua_jurusan(): void
    {
        foreach (['X', 'XI', 'XII'] as $gradeName) {
            GradeLevel::create(['name' => $gradeName]);
        }
        $this->seed(MajorSeeder::class);

        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Subject',
            'Create:Subject',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListSubjects::class)
            ->callAction('generateSubjects')
            ->assertNotified();

        $this->assertDatabaseCount('subjects', 56);
        $this->assertDatabaseHas('subjects', ['code' => 'MTK', 'name' => 'Matematika']);
        $this->assertDatabaseHas('subjects', [
            'code' => 'DDPK-TJKT-X',
            'name' => 'Dasar-dasar Program Keahlian',
            'grade_level_id' => GradeLevel::where('name', 'X')->value('id'),
            'major_id' => Major::where('code', 'TJKT')->value('id'),
        ]);
        $this->assertDatabaseHas('subjects', [
            'code' => 'MKK-DKV-XI',
            'grade_level_id' => GradeLevel::where('name', 'XI')->value('id'),
            'major_id' => Major::where('code', 'DKV')->value('id'),
        ]);
        $this->assertDatabaseHas('subjects', [
            'code' => 'KIK-TSM-XII',
            'grade_level_id' => GradeLevel::where('name', 'XII')->value('id'),
            'major_id' => Major::where('code', 'TSM')->value('id'),
        ]);
    }

    public function test_generate_mapel_mengenerate_tingkat_kelas_dan_jurusan_bila_belum_ada(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Subject',
            'Create:Subject',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListSubjects::class)
            ->callAction('generateSubjects')
            ->assertNotified();

        $this->assertDatabaseCount('grade_levels', 3);
        $this->assertDatabaseCount('majors', 7);
        $this->assertDatabaseCount('subjects', 56);
    }

    public function test_generate_mapel_tidak_menduplikasi_data_yang_sudah_ada(): void
    {
        foreach (['X', 'XI', 'XII'] as $gradeName) {
            GradeLevel::create(['name' => $gradeName]);
        }
        $this->seed(MajorSeeder::class);

        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Subject',
            'Create:Subject',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListSubjects::class)
            ->callAction('generateSubjects')
            ->assertNotified()
            ->callAction('generateSubjects')
            ->assertNotified();

        $this->assertDatabaseCount('subjects', 56);
        $this->assertSame(1, Subject::query()->where('code', 'MP-MPLB-XII')->count());
    }

    public function test_user_tanpa_izin_create_tidak_melihat_aksi_generate_mapel(): void
    {
        $guru = $this->makeUserWithRole('guru', [
            'ViewAny:Subject',
        ]);

        $this->actingAs($guru);

        Livewire::test(ListSubjects::class)
            ->assertActionHidden('generateSubjects');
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
