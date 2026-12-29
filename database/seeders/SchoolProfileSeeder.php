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
        $data = [
            'name' => 'UPTD SMKN Campalagian',
            'address' => 'Jl. Poros Tenggelang, Kec. Luyo, Kab. Polewali Mandar, Sulawesi Barat 91353',
            'phone' => '081241426570',
            'email' => 'smkn_camp@yahoo.co.id',
            'website' => 'https://www.smkncampalagian.sch.id',
        ];

        $legacyDummy = SchoolProfile::query()->where('npsn', '20260001')->first();

        if ($legacyDummy) {
            $legacyDummy->update(['npsn' => '40600658', ...$data]);

            return;
        }

        SchoolProfile::firstOrCreate(['npsn' => '40600658'], $data);
    }
}
