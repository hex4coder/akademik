<?php

namespace Database\Seeders;

use App\Models\GradeLevel;
use Illuminate\Database\Seeder;

class GradeLevelSeeder extends Seeder
{
    /**
     * Seed tingkat kelas X, XI, dan XII.
     */
    public function run(): void
    {
        self::generate();
    }

    /**
     * @return int Jumlah tingkat kelas baru yang dibuat.
     */
    public static function generate(): int
    {
        $created = 0;

        foreach (['X', 'XI', 'XII'] as $name) {
            $gradeLevel = GradeLevel::query()->firstOrCreate(['name' => $name]);

            if ($gradeLevel->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }
}
