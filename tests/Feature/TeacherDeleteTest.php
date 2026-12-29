<?php

namespace Tests\Feature;

use App\Filament\Resources\Teachers\Pages\EditTeacher;
use App\Filament\Resources\Teachers\Pages\ListTeachers;
use App\Models\Teacher;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TeacherDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_hapus_guru_tanpa_opsi_tidak_menghapus_akun_user(): void
    {
        $this->actingAs($this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'View:Teacher',
            'Update:Teacher',
            'Delete:Teacher',
            'Delete:User',
        ]));

        [$teacher, $user] = $this->makeTeacherWithAccount('Guru Satu', '198001012024211001', 'gurusatu@guru.smk.belajar.id');

        Livewire::test(EditTeacher::class, ['record' => $teacher->getKey()])
            ->callAction('delete', data: ['deleteUserAccount' => false])
            ->assertNotified();

        $this->assertModelMissing($teacher);
        $this->assertModelExists($user);
        $this->assertNull($user->fresh()?->deleted_at);
    }

    public function test_hapus_guru_dengan_opsi_menghapus_akun_user_terkait(): void
    {
        $this->actingAs($this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'View:Teacher',
            'Update:Teacher',
            'Delete:Teacher',
            'Delete:User',
        ]));

        [$teacher, $user] = $this->makeTeacherWithAccount('Guru Satu', '198001012024211001', 'gurusatu@guru.smk.belajar.id');

        Livewire::test(EditTeacher::class, ['record' => $teacher->getKey()])
            ->callAction('delete', data: ['deleteUserAccount' => true])
            ->assertNotified();

        $this->assertModelMissing($teacher);
        $this->assertSoftDeleted($user);
    }

    public function test_hapus_guru_dari_tabel_dapat_menghapus_akun_user(): void
    {
        $this->actingAs($this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'Delete:Teacher',
            'DeleteAny:Teacher',
            'Delete:User',
        ]));

        [$teacher, $user] = $this->makeTeacherWithAccount('Guru Satu', '198001012024211001', 'gurusatu@guru.smk.belajar.id');

        Livewire::test(ListTeachers::class)
            ->callTableAction('delete', $teacher, data: ['deleteUserAccount' => true])
            ->assertNotified();

        $this->assertModelMissing($teacher);
        $this->assertSoftDeleted($user);
    }

    public function test_hapus_massal_guru_dapat_menghapus_akun_user_terpilih(): void
    {
        $this->actingAs($this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'Delete:Teacher',
            'DeleteAny:Teacher',
            'Delete:User',
        ]));

        [$teacherA, $userA] = $this->makeTeacherWithAccount('Guru Satu', '198001012024211001', 'gurusatu@guru.smk.belajar.id');
        [$teacherB, $userB] = $this->makeTeacherWithAccount('Guru Dua', '198502022024212002', 'gurudua@guru.smk.belajar.id');

        Livewire::test(ListTeachers::class)
            ->callTableBulkAction('delete', [$teacherA, $teacherB], data: ['deleteUserAccount' => true])
            ->assertNotified();

        $this->assertModelMissing($teacherA);
        $this->assertModelMissing($teacherB);
        $this->assertSoftDeleted($userA);
        $this->assertSoftDeleted($userB);
    }

    public function test_akun_user_tidak_dihapus_tanpa_izin_delete_user(): void
    {
        $this->actingAs($this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'View:Teacher',
            'Update:Teacher',
            'Delete:Teacher',
        ]));

        [$teacher, $user] = $this->makeTeacherWithAccount('Guru Satu', '198001012024211001', 'gurusatu@guru.smk.belajar.id');

        Livewire::test(EditTeacher::class, ['record' => $teacher->getKey()])
            ->callAction('delete', data: ['deleteUserAccount' => true])
            ->assertNotified();

        $this->assertModelMissing($teacher);
        $this->assertModelExists($user);
        $this->assertNull($user->fresh()?->deleted_at);
    }

    /**
     * @return array{0: Teacher, 1: User}
     */
    private function makeTeacherWithAccount(string $name, string $nip, string $email): array
    {
        $user = User::factory()->create([
            'name' => $name,
            'email' => $email,
        ]);

        $teacher = Teacher::query()->create([
            'name' => $name,
            'nip' => $nip,
            'user_id' => $user->id,
        ]);

        return [$teacher, $user];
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
