<?php

namespace Database\Seeders;

use App\Models\GradeLevel;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['X', 'XI', 'XII'] as $gradeName) {
            GradeLevel::firstOrCreate(['name' => $gradeName]);
        }

        $this->call([
            SchoolProfileSeeder::class,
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
