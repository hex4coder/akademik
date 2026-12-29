<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    /**
     * Seed profil resmi UPTD SMKN Campalagian berdasarkan data Dapodik/Kemendikdasmen.
     */
    public function run(): void
    {
        self::generate();
    }

    /**
     * Isi atau perbarui profil sekolah dengan data resmi tanpa menduplikasi baris.
     */
    public static function generate(): void
    {
        $data = [
            'name' => 'UPTD SMKN Campalagian',
            'address' => 'Jl. Poros Tenggelang, Kec. Luyo, Kab. Polewali Mandar, Sulawesi Barat 91353',
            'phone' => '081241426570',
            'email' => 'smkn_camp@yahoo.co.id',
            'website' => 'https://www.smkncampalagian.sch.id',
        ];

        $profile = SchoolProfile::query()->where('npsn', '40600658')->first()
            ?? SchoolProfile::query()->where('npsn', '20260001')->first();

        if ($profile) {
            $profile->update(['npsn' => '40600658', ...$data]);

            return;
        }

        SchoolProfile::query()->create(['npsn' => '40600658', ...$data]);
    }
}
