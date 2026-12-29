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
        self::generate();
    }

    /**
     * @return int Jumlah jurusan baru yang dibuat.
     */
    public static function generate(): int
    {
        return GenerateMajorsAction::generate();
    }
}
