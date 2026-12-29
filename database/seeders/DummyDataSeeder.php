<?php

namespace Database\Seeders;

use App\Models\GradeLevel;
use App\Models\SchoolProfile;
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

        foreach (['X', 'XI', 'XII'] as $gradeName) {
            GradeLevel::firstOrCreate(['name' => $gradeName]);
        }

        $this->call([
            AcademicCalendarSeeder::class,
            MajorSeeder::class,
            UserSeeder::class,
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
