<?php

namespace Database\Seeders;

use App\Filament\Actions\GenerateMajorsAction;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    /**
     * Seed jurusan default sekolah.
     */
    public function run(): void
    {
        GenerateMajorsAction::generate();
    }
}
