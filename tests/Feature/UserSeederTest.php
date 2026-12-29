<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_akun_admin_dengan_sandi_123_secara_idempoten(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $this->assertSame(1, User::count());

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('Administrator', $admin->name);
        $this->assertTrue(Hash::check('123', $admin->password));
        $this->assertTrue($admin->hasRole('admin'));
    }

    public function test_database_seeder_menyertakan_akun_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('Administrator', $admin->name);
        $this->assertTrue(Hash::check('123', $admin->password));
        $this->assertTrue($admin->hasRole('admin'));
    }
}
