<?php

namespace Tests\Feature;

use App\Filament\Resources\Majors\Pages\ListMajors;
use App\Models\Major;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GenerateMajorsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_dapat_generate_jurusan_default(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Major',
            'Create:Major',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListMajors::class)
            ->callAction('generateMajors')
            ->assertNotified();

        $this->assertDatabaseHas('majors', ['code' => 'TO', 'name' => 'Teknik Otomotif']);
        $this->assertDatabaseHas('majors', ['code' => 'BSN', 'name' => 'Busana']);
        $this->assertDatabaseHas('majors', ['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer dan Telekomunikasi']);
        $this->assertDatabaseHas('majors', ['code' => 'MPLB', 'name' => 'Manajemen Perkantoran dan Layanan Bisnis']);
        $this->assertDatabaseHas('majors', ['code' => 'AKL', 'name' => 'Akuntansi dan Keuangan Lembaga']);
        $this->assertDatabaseHas('majors', ['code' => 'DKV', 'name' => 'Desain Komunikasi Visual']);
        $this->assertDatabaseHas('majors', ['code' => 'TSM', 'name' => 'Teknik Sepeda Motor']);
        $this->assertDatabaseCount('majors', 7);
    }

    public function test_generate_jurusan_tidak_menduplikasi_data_yang_sudah_ada(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Major',
            'Create:Major',
        ]);

        Major::query()->create([
            'code' => 'DKV',
            'name' => 'Desain Komunikasi Visual',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListMajors::class)
            ->callAction('generateMajors')
            ->assertNotified()
            ->callAction('generateMajors')
            ->assertNotified();

        $this->assertDatabaseCount('majors', 7);
        $this->assertSame('Desain Komunikasi Visual', Major::query()->where('code', 'DKV')->value('name'));
    }

    public function test_user_tanpa_izin_create_tidak_melihat_aksi_generate_jurusan(): void
    {
        $guru = $this->makeUserWithRole('guru', [
            'ViewAny:Major',
        ]);

        $this->actingAs($guru);

        Livewire::test(ListMajors::class)
            ->assertActionHidden('generateMajors');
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
