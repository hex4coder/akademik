<?php

namespace Tests\Feature;

use App\Filament\Pages\Profile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfilePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_halaman_profil_dapat_diakses_oleh_user_terautentikasi(): void
    {
        $user = $this->makeUser('Admin', 'admin@example.com');

        $this->actingAs($user)
            ->get(Profile::getUrl())
            ->assertOk();

        Livewire::test(Profile::class)
            ->assertSee('Profil Saya')
            ->assertSee('Nama')
            ->assertSee('Kata Sandi Baru')
            ->assertSee('Simpan Perubahan');
    }

    public function test_user_dapat_mengubah_nama_tanpa_mengubah_kata_sandi(): void
    {
        $user = $this->makeUser('Nama Lama', 'profil@example.com');

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'name' => 'Nama Baru',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'profil@example.com',
        ]);
        $this->assertTrue(Hash::check('123', $user->fresh()->password));
    }

    public function test_user_dapat_mengubah_email_dengan_kata_sandi_saat_ini_yang_benar(): void
    {
        $user = $this->makeUser('Admin', 'profil@example.com');

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'email' => 'adminbaru@example.com',
                'currentPassword' => '123',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'adminbaru@example.com',
        ]);
    }

    public function test_user_dapat_mengubah_kata_sandi_dengan_kata_sandi_saat_ini_yang_benar(): void
    {
        $user = $this->makeUser('Admin', 'profil@example.com');

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'password' => 'sandibaru123',
                'passwordConfirmation' => 'sandibaru123',
                'currentPassword' => '123',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertTrue(Hash::check('sandibaru123', $user->fresh()->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Admin',
            'email' => 'profil@example.com',
        ]);
    }

    public function test_perubahan_kata_sandi_ditolak_bila_kata_sandi_saat_ini_salah(): void
    {
        $user = $this->makeUser('Admin', 'profil@example.com');

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'password' => 'sandibaru123',
                'passwordConfirmation' => 'sandibaru123',
                'currentPassword' => 'salah',
            ])
            ->call('save')
            ->assertHasFormErrors(['currentPassword']);

        $this->assertTrue(Hash::check('123', $user->fresh()->password));
    }

    public function test_perubahan_kata_sandi_ditolak_bila_konfirmasi_tidak_cocok(): void
    {
        $user = $this->makeUser('Admin', 'profil@example.com');

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'password' => 'sandibaru123',
                'passwordConfirmation' => 'bedasekali',
                'currentPassword' => '123',
            ])
            ->call('save')
            ->assertHasFormErrors(['password']);

        $this->assertTrue(Hash::check('123', $user->fresh()->password));
    }

    public function test_kata_sandi_baru_minimal_tiga_karakter(): void
    {
        $user = $this->makeUser('Admin', 'profil@example.com');

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->fillForm([
                'password' => '12',
                'passwordConfirmation' => '12',
                'currentPassword' => '123',
            ])
            ->call('save')
            ->assertHasFormErrors(['password']);

        $this->assertTrue(Hash::check('123', $user->fresh()->password));
    }

    private function makeUser(string $name, string $email): User
    {
        $user = User::factory()->create([
            'name' => $name,
            'email' => $email,
            'password' => '123',
        ]);
        $user->assignRole(Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']));

        return $user;
    }
}
