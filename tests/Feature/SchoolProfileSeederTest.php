<?php

namespace Tests\Feature;

use App\Models\SchoolProfile;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SchoolProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolProfileSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_profil_resmi_sekolah_secara_idempoten(): void
    {
        $this->seed(SchoolProfileSeeder::class);
        $this->seed(SchoolProfileSeeder::class);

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

    public function test_seeder_memperbarui_profil_contoh_lama_tanpa_menduplikasi_baris(): void
    {
        $legacy = SchoolProfile::query()->create([
            'npsn' => '20260001',
            'name' => 'SMK Contoh',
            'address' => 'Jl. Pendidikan No. 1',
            'phone' => '021-0000000',
            'email' => 'admin@smkcontoh.sch.id',
            'website' => 'https://smkcontoh.sch.id',
        ]);

        $this->seed(SchoolProfileSeeder::class);

        $this->assertDatabaseCount('school_profiles', 1);
        $this->assertDatabaseHas('school_profiles', [
            'id' => $legacy->id,
            'npsn' => '40600658',
            'name' => 'UPTD SMKN Campalagian',
            'email' => 'smkn_camp@yahoo.co.id',
        ]);
    }

    public function test_database_seeder_menyertakan_profil_sekolah_resmi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('school_profiles', [
            'npsn' => '40600658',
            'name' => 'UPTD SMKN Campalagian',
        ]);
    }
}
