<?php

namespace Tests\Feature;

use App\Filament\Resources\GradeLevels\Pages\ListGradeLevels;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GenerateGradeLevelsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_generate_tingkat_kelas(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:GradeLevel',
            'Create:GradeLevel',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListGradeLevels::class)
            ->callAction('generateGradeLevels')
            ->assertNotified();

        $this->assertDatabaseCount('grade_levels', 3);
        $this->assertDatabaseHas('grade_levels', ['name' => 'X']);
        $this->assertDatabaseHas('grade_levels', ['name' => 'XI']);
        $this->assertDatabaseHas('grade_levels', ['name' => 'XII']);
    }

    public function test_generate_tingkat_kelas_tidak_menduplikasi_data_yang_sudah_ada(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:GradeLevel',
            'Create:GradeLevel',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListGradeLevels::class)
            ->callAction('generateGradeLevels')
            ->assertNotified()
            ->callAction('generateGradeLevels')
            ->assertNotified();

        $this->assertDatabaseCount('grade_levels', 3);
    }

    public function test_user_tanpa_izin_create_tidak_melihat_aksi_generate_tingkat_kelas(): void
    {
        $guru = $this->makeUserWithRole('guru', [
            'ViewAny:GradeLevel',
        ]);

        $this->actingAs($guru);

        Livewire::test(ListGradeLevels::class)
            ->assertActionHidden('generateGradeLevels');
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
