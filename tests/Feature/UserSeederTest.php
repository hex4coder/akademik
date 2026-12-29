<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_akun_admin_dan_guru_dengan_sandi_123_secara_idempoten(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $this->assertSame(3, User::count());
        $this->assertSame(2, Teacher::count());

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('Administrator', $admin->name);
        $this->assertTrue(Hash::check('123', $admin->password));
        $this->assertTrue($admin->hasRole('admin'));

        $this->assertTeacherAccountsExist();
    }

    public function test_database_seeder_menyertakan_akun_admin_dan_guru(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('Administrator', $admin->name);
        $this->assertTrue(Hash::check('123', $admin->password));
        $this->assertTrue($admin->hasRole('admin'));

        $this->assertTeacherAccountsExist();
    }

    private function assertTeacherAccountsExist(): void
    {
        $teachers = [
            [
                'name' => 'ARDAN, S.Kom',
                'email' => 'ardan43@guru.smk.belajar.id',
                'nip' => '199603142022211001',
            ],
            [
                'name' => 'UNI ANATASYA, S.Kom',
                'email' => 'unianatasya04@guru.smk.belajar.id',
                'nip' => '199304202024212048',
            ],
        ];

        foreach ($teachers as $data) {
            $user = User::where('email', $data['email'])->firstOrFail();
            $this->assertSame($data['name'], $user->name);
            $this->assertTrue(Hash::check('123', $user->password));
            $this->assertTrue($user->hasRole('guru'));
            $this->assertDatabaseHas('teachers', [
                'name' => $data['name'],
                'nip' => $data['nip'],
                'user_id' => $user->id,
            ]);
        }
    }
}
