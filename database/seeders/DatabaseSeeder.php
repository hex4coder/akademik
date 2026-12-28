<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * DummyDataSeeder menyiapkan data dasar (profil sekolah, tahun ajaran, semester,
     * tingkat, jurusan, dan akun admin) lalu memanggil seluruh seeder lainnya secara
     * berurutan sesuai ketergantungan datanya.
     */
    public function run(): void
    {
        $this->call(DummyDataSeeder::class);
    }
}
