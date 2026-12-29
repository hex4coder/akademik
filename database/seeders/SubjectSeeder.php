<?php

namespace Database\Seeders;

use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Seed mata pelajaran umum dan kejuruan sesuai jenjang kelas.
     */
    public function run(): void
    {
        self::generate();
    }

    /**
     * Isi mapel umum dan mapel kejuruan (DDPK X, MKK/MP/KIK XI-XII) untuk setiap jurusan.
     */
    public static function generate(): void
    {
        GradeLevelSeeder::generate();
        MajorSeeder::generate();

        $gradeIds = GradeLevel::whereIn('name', ['X', 'XI', 'XII'])->pluck('id', 'name');

        self::migrateLegacyVocationalSubjects();

        $generalSubjects = [
            ['MTK', 'Matematika', null],
            ['BIN', 'Bahasa Indonesia', null],
            ['BING', 'Bahasa Inggris', null],
            ['PPKN', 'Pendidikan Pancasila dan Kewarganegaraan', null],
            ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan', null],
            ['SENI', 'Seni Budaya', null],
            ['INF', 'Informatika', 'X'],
        ];

        foreach ($generalSubjects as [$code, $name, $gradeName]) {
            Subject::firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'grade_level_id' => $gradeName ? ($gradeIds[$gradeName] ?? null) : null,
                    'major_id' => null,
                ]
            );
        }

        if (! $gradeIds->has(['X', 'XI', 'XII'])) {
            return;
        }

        $kejuruanByGrade = [
            'X' => [
                'DDPK' => 'Dasar-dasar Program Keahlian',
            ],
            'XI' => [
                'MP' => 'Mapel Pilihan Kejuruan',
                'MKK' => 'Mapel Konsentrasi Keahlian',
                'KIK' => 'Mapel Kreatifitas, Inovasi dan Kewirausahaan',
            ],
            'XII' => [
                'MP' => 'Mapel Pilihan Kejuruan',
                'MKK' => 'Mapel Konsentrasi Keahlian',
                'KIK' => 'Mapel Kreatifitas, Inovasi dan Kewirausahaan',
            ],
        ];

        foreach (Major::query()->pluck('id', 'code') as $majorCode => $majorId) {
            foreach ($kejuruanByGrade as $gradeName => $subjectKinds) {
                foreach ($subjectKinds as $kind => $name) {
                    Subject::firstOrCreate(
                        ['code' => "{$kind}-{$majorCode}-{$gradeName}"],
                        [
                            'name' => $name,
                            'grade_level_id' => $gradeIds[$gradeName],
                            'major_id' => $majorId,
                        ]
                    );
                }
            }
        }
    }

    /**
     * Ubah kode mapel dasar lama ke format DDPK tanpa memutus relasi penugasan mengajar.
     */
    private static function migrateLegacyVocationalSubjects(): void
    {
        $legacyCodes = [
            'DKV01' => 'DDPK-DKV-X',
            'TJKT01' => 'DDPK-TJKT-X',
            'MPLB01' => 'DDPK-MPLB-X',
        ];

        foreach ($legacyCodes as $oldCode => $newCode) {
            $legacy = Subject::query()->where('code', $oldCode)->first();

            if (! $legacy || Subject::query()->where('code', $newCode)->exists()) {
                continue;
            }

            $legacy->update([
                'code' => $newCode,
                'name' => 'Dasar-dasar Program Keahlian',
            ]);
        }
    }
}
