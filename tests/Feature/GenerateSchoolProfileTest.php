<?php

namespace Tests\Feature;

use App\Filament\Resources\SchoolProfiles\Pages\ListSchoolProfiles;
use App\Models\SchoolProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GenerateSchoolProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_generate_profil_sekolah_resmi(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:SchoolProfile',
            'Create:SchoolProfile',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListSchoolProfiles::class)
            ->callAction('generateSchoolProfile')
            ->assertNotified();

        $this->assertDatabaseCount('school_profiles', 1);
        $this->assertDatabaseHas('school_profiles', [
            'npsn' => '40600658',
            'name' => 'UPTD SMKN Campalagian',
            'address' => 'Jl. Poros Tenggelang, Kec. Luyo, Kab. Polewali Mandar, Sulawesi Barat 91353',
            'phone' => '081241426570',
            'email' => 'smkn_camp@yahoo.co.id',
            'website' => 'https://www.smkncampalagian.sch.id',
        ]);
    }

    public function test_generate_profil_sekolah_memperbarui_data_lama_tanpa_menduplikasi(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:SchoolProfile',
            'Create:SchoolProfile',
        ]);

        $existing = SchoolProfile::query()->create([
            'npsn' => '20260001',
            'name' => 'SMK Contoh',
            'address' => 'Jl. Pendidikan No. 1',
            'logo_path' => 'school-logos/logo.png',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListSchoolProfiles::class)
            ->callAction('generateSchoolProfile')
            ->assertNotified()
            ->callAction('generateSchoolProfile')
            ->assertNotified();

        $this->assertDatabaseCount('school_profiles', 1);
        $this->assertDatabaseHas('school_profiles', [
            'id' => $existing->id,
            'npsn' => '40600658',
            'name' => 'UPTD SMKN Campalagian',
            'logo_path' => 'school-logos/logo.png',
        ]);
    }

    public function test_user_tanpa_izin_create_tidak_melihat_aksi_generate_sekolah(): void
    {
        $guru = $this->makeUserWithRole('guru', [
            'ViewAny:SchoolProfile',
        ]);

        $this->actingAs($guru);

        Livewire::test(ListSchoolProfiles::class)
            ->assertActionHidden('generateSchoolProfile');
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
