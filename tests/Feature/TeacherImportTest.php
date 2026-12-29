<?php

namespace Tests\Feature;

use App\Filament\Imports\TeacherImporter;
use App\Filament\Resources\Teachers\Pages\CreateTeacher;
use App\Filament\Resources\Teachers\Pages\ListTeachers;
use App\Models\Teacher;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TeacherImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_teacher_importer_creates_teacher_and_user_account(): void
    {
        $rows = [
            [
                'name' => 'Budi Santoso, S.Pd.',
                'nip' => '198001012024211001',
                'email' => 'budi@guru.smk.belajar.id',
                'password' => '',
            ],
            [
                'name' => 'Siti Aminah, S.Kom.',
                'nip' => '198502022024212002',
                'email' => 'siti@guru.smk.belajar.id',
                'password' => 'rahasia123',
            ],
        ];

        $import = TeacherImporter::test(columnMap: [
            'name' => 'name',
            'nip' => 'nip',
            'email' => 'email',
            'password' => 'password',
        ]);

        foreach ($rows as $row) {
            $import->import($row)->assertImported();
        }

        $this->assertDatabaseCount('teachers', 2);

        $budi = Teacher::query()->where('nip', '198001012024211001')->firstOrFail();
        $this->assertNotNull($budi->user_id);
        $this->assertDatabaseHas('users', [
            'id' => $budi->user_id,
            'name' => 'Budi Santoso, S.Pd.',
            'email' => 'budi@guru.smk.belajar.id',
        ]);
        $this->assertTrue($budi->user->hasRole('guru'));
        $this->assertTrue(Hash::check('198001012024211001', $budi->user->password));

        $siti = Teacher::query()->where('nip', '198502022024212002')->firstOrFail();
        $this->assertTrue($siti->user->hasRole('guru'));
        $this->assertTrue(Hash::check('rahasia123', $siti->user->password));
    }

    public function test_teacher_importer_updates_existing_teacher_and_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@guru.smk.belajar.id',
        ]);
        $teacher = Teacher::query()->create([
            'name' => 'Nama Lama',
            'nip' => '198001012024211001',
            'user_id' => $user->id,
        ]);

        TeacherImporter::test(columnMap: [
            'name' => 'name',
            'nip' => 'nip',
            'email' => 'email',
            'password' => 'password',
        ])->import([
            'name' => 'Nama Baru',
            'nip' => '198001012024211001',
            'email' => 'baru@guru.smk.belajar.id',
            'password' => '',
        ])->assertImported();

        $this->assertDatabaseCount('teachers', 1);
        $this->assertDatabaseCount('users', 1);
        $teacher->refresh();
        $this->assertSame('Nama Baru', $teacher->name);
        $this->assertSame($user->id, $teacher->user_id);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@guru.smk.belajar.id',
        ]);
    }

    public function test_create_teacher_page_creates_user_account_with_guru_role(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'Create:Teacher',
        ]);

        $this->actingAs($admin);

        Livewire::test(CreateTeacher::class)
            ->fillForm([
                'name' => 'Guru Baru',
                'nip' => '199001012025211001',
                'email' => 'gurubaru@guru.smk.belajar.id',
                'password' => 'password123',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $teacher = Teacher::query()->where('nip', '199001012025211001')->firstOrFail();
        $this->assertNotNull($teacher->user_id);
        $this->assertDatabaseHas('users', [
            'id' => $teacher->user_id,
            'email' => 'gurubaru@guru.smk.belajar.id',
            'name' => 'Guru Baru',
        ]);
        $this->assertTrue($teacher->user->hasRole('guru'));
    }

    public function test_list_teachers_page_has_import_action_for_authorized_user(): void
    {
        $admin = $this->makeUserWithRole('admin', [
            'ViewAny:Teacher',
            'Create:Teacher',
        ]);

        $this->actingAs($admin);

        Livewire::test(ListTeachers::class)
            ->assertActionVisible('import');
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
