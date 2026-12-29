<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GradeLevelSeeder::class,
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
