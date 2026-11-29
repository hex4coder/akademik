<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\SchoolProfile;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        SchoolProfile::firstOrCreate(
            ['npsn' => '20260001'],
            [
                'name' => 'SMK Contoh',
                'address' => 'Jl. Pendidikan No. 1',
                'phone' => '021-0000000',
                'email' => 'admin@smkcontoh.sch.id',
                'website' => 'https://smkcontoh.sch.id',
            ]
        );

        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2026/2027'],
            [
                'start_date' => '2026-07-01',
                'end_date' => '2027-06-30',
                'is_active' => true,
            ]
        );

        $academicYear->update(['is_active' => true]);

        Semester::firstOrCreate(
            [
                'academic_year_id' => $academicYear->id,
                'name' => 'Ganjil',
            ],
            [
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
                'is_active' => true,
            ]
        )->update(['is_active' => true]);

        foreach (['X', 'XI', 'XII'] as $gradeName) {
            GradeLevel::firstOrCreate(['name' => $gradeName]);
        }

        $majors = [
            'DKV' => 'Desain Komunikasi Visual',
            'TJKT' => 'Teknik Jaringan Komputer',
            'MPLB' => 'Manajemen Perkantoran dan Layanan Bisnis',
        ];

        foreach ($majors as $code => $name) {
            Major::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => '123',
            ]
        );

        $this->call([
            RolesAndPermissionsSeeder::class,
            TeacherSeeder::class,
            ProfileSeeder::class,
            SubjectSeeder::class,
            AcademicDataSeeder::class,
            TeachingAssignmentSeeder::class,
            HomeroomAssignmentSeeder::class,
            ScheduleSeeder::class,
            AttendanceStatusSeeder::class,
            AssessmentComponentSeeder::class,
            AttendanceSessionSeeder::class,
            AttendanceSeeder::class,
            AssignmentSeeder::class,
            AssignmentScoreSeeder::class,
        ]);
    }
}
