<?php

namespace Tests\Feature;

use App\Filament\Resources\AssessmentComponents\Pages\ListAssessmentComponents;
use App\Filament\Resources\Assignments\Pages\ListAssignments;
use App\Filament\Resources\AssignmentScores\Pages\ListAssignmentScores;
use App\Filament\Resources\Attendances\Pages\ListAttendances;
use App\Filament\Resources\AttendanceSessions\Pages\ListAttendanceSessions;
use App\Filament\Resources\ClassEnrollments\Pages\ListClassEnrollments;
use App\Filament\Resources\GradeLevels\Pages\ListGradeLevels;
use App\Filament\Resources\HomeroomAssignments\Pages\ListHomeroomAssignments;
use App\Filament\Resources\Majors\Pages\ListMajors;
use App\Filament\Resources\Schedules\Pages\ListSchedules;
use App\Filament\Resources\SchoolClasses\Pages\ListSchoolClasses;
use App\Filament\Resources\Subjects\Pages\ListSubjects;
use App\Filament\Resources\Teachers\Pages\ListTeachers;
use App\Filament\Resources\TeachingAssignments\Pages\ListTeachingAssignments;
use App\Models\AcademicYear;
use App\Models\AssessmentComponent;
use App\Models\Assignment;
use App\Models\AssignmentScore;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\AttendanceStatus;
use App\Models\ClassEnrollment;
use App\Models\GradeLevel;
use App\Models\HomeroomAssignment;
use App\Models\Major;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivePeriodTabsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_semester_active_hanya_mengambil_semester_pada_tahun_ajaran_aktif(): void
    {
        $this->makePeriod('2025/2026', false, 'Ganjil', true, '2025-07-01', '2025-12-31', 1);
        $current = $this->makePeriod('2026/2027', true, 'Ganjil', true, '2026-07-01', '2026-12-31', 1);

        $this->assertTrue(Semester::active()->is($current['semester']));
    }

    public function test_semua_list_akademik_memilih_periode_aktif_secara_default(): void
    {
        $fixtures = $this->makeFixtures();

        $admin = $this->makeAdmin();
        $this->actingAs($admin);

        $semesterLists = [
            ListTeachingAssignments::class => ['teachingAssignment', 'active_semester'],
            ListSchedules::class => ['schedule', 'active_semester'],
            ListAttendanceSessions::class => ['attendanceSession', 'active_semester'],
            ListAttendances::class => ['attendance', 'active_semester'],
            ListAssessmentComponents::class => ['assessmentComponent', 'active_semester'],
            ListAssignments::class => ['assignment', 'active_semester'],
            ListAssignmentScores::class => ['assignmentScore', 'active_semester'],
        ];

        foreach ($semesterLists as $listClass => [$key, $expectedTab]) {
            Livewire::test($listClass)
                ->assertSet('activeTab', $expectedTab)
                ->assertCanSeeTableRecords([$fixtures['current'][$key]])
                ->assertCanNotSeeTableRecords([
                    $fixtures['other_in_active_year'][$key],
                    $fixtures['old'][$key],
                ]);
        }

        $yearLists = [
            ListSchoolClasses::class => 'schoolClass',
            ListHomeroomAssignments::class => 'homeroom',
            ListClassEnrollments::class => 'enrollment',
        ];

        foreach ($yearLists as $listClass => $key) {
            Livewire::test($listClass)
                ->assertSet('activeTab', 'active_year')
                ->assertCanSeeTableRecords([
                    $fixtures['current'][$key],
                    $fixtures['other_in_active_year'][$key],
                ])
                ->assertCanNotSeeTableRecords([$fixtures['old'][$key]]);
        }
    }

    public function test_tab_tahun_ajaran_aktif_menampilkan_seluruh_semester_dalam_tahun_ajaran_aktif(): void
    {
        $fixtures = $this->makeFixtures();

        $this->actingAs($this->makeAdmin());

        $semesterLists = [
            ListTeachingAssignments::class => 'teachingAssignment',
            ListSchedules::class => 'schedule',
            ListAttendanceSessions::class => 'attendanceSession',
            ListAttendances::class => 'attendance',
            ListAssessmentComponents::class => 'assessmentComponent',
            ListAssignments::class => 'assignment',
            ListAssignmentScores::class => 'assignmentScore',
        ];

        foreach ($semesterLists as $listClass => $key) {
            Livewire::test($listClass)
                ->set('activeTab', 'active_year')
                ->assertCanSeeTableRecords([
                    $fixtures['current'][$key],
                    $fixtures['other_in_active_year'][$key],
                ])
                ->assertCanNotSeeTableRecords([$fixtures['old'][$key]]);
        }
    }

    public function test_tab_semua_data_menampilkan_seluruh_periode(): void
    {
        $fixtures = $this->makeFixtures();

        $this->actingAs($this->makeAdmin());

        $lists = [
            ListSchoolClasses::class => 'schoolClass',
            ListHomeroomAssignments::class => 'homeroom',
            ListClassEnrollments::class => 'enrollment',
            ListTeachingAssignments::class => 'teachingAssignment',
            ListSchedules::class => 'schedule',
            ListAttendanceSessions::class => 'attendanceSession',
            ListAttendances::class => 'attendance',
            ListAssessmentComponents::class => 'assessmentComponent',
            ListAssignments::class => 'assignment',
            ListAssignmentScores::class => 'assignmentScore',
        ];

        foreach ($lists as $listClass => $key) {
            Livewire::test($listClass)
                ->set('activeTab', 'all')
                ->assertCanSeeTableRecords([
                    $fixtures['current'][$key],
                    $fixtures['other_in_active_year'][$key],
                    $fixtures['old'][$key],
                ]);
        }
    }

    public function test_tab_mapel_pada_tugas_dan_komponen_penilaian_tetap_terbatas_ke_semester_aktif(): void
    {
        $fixtures = $this->makeFixtures();

        $this->actingAs($this->makeAdmin());

        $subjectTab = 'subject_'.$fixtures['subject']->id;

        Livewire::test(ListAssignments::class)
            ->set('activeTab', $subjectTab)
            ->assertCanSeeTableRecords([$fixtures['current']['assignment']])
            ->assertCanNotSeeTableRecords([
                $fixtures['other_in_active_year']['assignment'],
                $fixtures['old']['assignment'],
            ]);

        Livewire::test(ListAssessmentComponents::class)
            ->set('activeTab', $subjectTab)
            ->assertCanSeeTableRecords([$fixtures['current']['assessmentComponent']])
            ->assertCanNotSeeTableRecords([
                $fixtures['other_in_active_year']['assessmentComponent'],
                $fixtures['old']['assessmentComponent'],
            ]);
    }

    public function test_belum_ada_periode_aktif_maka_tampil_semua_data(): void
    {
        $fixtures = $this->makeFixtures();

        AcademicYear::query()->update(['is_active' => false]);
        Semester::query()->update(['is_active' => false]);

        $this->actingAs($this->makeAdmin());

        Livewire::test(ListTeachingAssignments::class)
            ->assertSet('activeTab', 'all')
            ->assertCanSeeTableRecords([
                $fixtures['current']['teachingAssignment'],
                $fixtures['other_in_active_year']['teachingAssignment'],
                $fixtures['old']['teachingAssignment'],
            ]);

        Livewire::test(ListSchoolClasses::class)
            ->assertSet('activeTab', 'all')
            ->assertCanSeeTableRecords([
                $fixtures['current']['schoolClass'],
                $fixtures['other_in_active_year']['schoolClass'],
                $fixtures['old']['schoolClass'],
            ]);
    }

    public function test_list_master_data_tidak_mendapatkan_tab_periode(): void
    {
        $this->actingAs($this->makeAdmin());

        foreach ([
            ListGradeLevels::class,
            ListMajors::class,
            ListSubjects::class,
            ListTeachers::class,
        ] as $listClass) {
            Livewire::test($listClass)->assertSet('activeTab', null);
        }
    }

    /**
     * @return array{current: array<string, mixed>, other_in_active_year: array<string, mixed>, old: array<string, mixed>, subject: Subject}
     */
    private function makeFixtures(): array
    {
        $old = $this->makePeriod('2025/2026', false, 'Ganjil', false, '2025-07-01', '2025-12-31', 1);
        $otherInActiveYear = $this->makePeriod('2026/2027', true, 'Genap', false, '2027-01-01', '2027-06-30', 2);
        $current = $this->makePeriod('2026/2027', true, 'Ganjil', true, '2026-07-01', '2026-12-31', 1);

        return [
            'current' => $current,
            'other_in_active_year' => $otherInActiveYear,
            'old' => $old,
            'subject' => $current['subject'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function makePeriod(
        string $academicYearName,
        bool $academicYearActive,
        string $semesterName,
        bool $semesterActive,
        string $startDate,
        string $endDate,
        int $groupNumber,
    ): array {
        $grade = GradeLevel::firstOrCreate(['name' => 'X']);
        $major = Major::firstOrCreate(['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer dan Telekomunikasi']);
        $subject = Subject::firstOrCreate(['code' => 'MTK', 'name' => 'Matematika']);
        $teacher = Teacher::firstOrCreate(['name' => 'Guru Satu', 'nip' => '111111111111111111']);
        $status = AttendanceStatus::firstOrCreate([
            'code' => 'HDR',
            'name' => 'Hadir',
            'numeric_value' => 100,
            'is_active' => true,
        ]);

        $academicYear = AcademicYear::firstOrCreate(
            ['name' => $academicYearName],
            [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_active' => $academicYearActive,
            ]
        );

        $semester = Semester::create([
            'academic_year_id' => $academicYear->id,
            'name' => $semesterName,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => $semesterActive,
        ]);

        $schoolClass = SchoolClass::create([
            'academic_year_id' => $academicYear->id,
            'grade_level_id' => $grade->id,
            'major_id' => $major->id,
            'group_number' => $groupNumber,
            'name' => "X TJKT {$groupNumber} ({$academicYearName} {$semesterName})",
        ]);

        $homeroom = HomeroomAssignment::create([
            'teacher_id' => $teacher->id,
            'school_class_id' => $schoolClass->id,
        ]);

        $student = Student::create([
            'nis' => $academicYear->id.'-'.$semester->id,
            'name' => 'Siswa '.$academicYearName.' '.$semesterName,
            'status' => 'active',
        ]);

        $enrollment = ClassEnrollment::create([
            'student_id' => $student->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'status' => 'active',
            'enrolled_at' => $startDate,
        ]);

        $teachingAssignment = TeachingAssignment::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'semester_id' => $semester->id,
        ]);

        $schedule = Schedule::create([
            'teaching_assignment_id' => $teachingAssignment->id,
            'day_of_week' => 'Senin',
            'start_time' => '07:00:00',
            'end_time' => '08:30:00',
            'room' => 'R. 101',
        ]);

        $attendanceSession = AttendanceSession::create([
            'schedule_id' => $schedule->id,
            'date' => $startDate,
        ]);

        $attendance = Attendance::create([
            'attendance_session_id' => $attendanceSession->id,
            'student_id' => $student->id,
            'attendance_status_id' => $status->id,
        ]);

        $assessmentComponent = AssessmentComponent::create([
            'teaching_assignment_id' => $teachingAssignment->id,
            'name' => 'Tugas '.$semesterName,
            'weight' => 20,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $assignment = Assignment::create([
            'teaching_assignment_id' => $teachingAssignment->id,
            'assessment_component_id' => $assessmentComponent->id,
            'title' => 'Tugas '.$academicYearName.' '.$semesterName,
            'due_date' => $startDate,
            'max_score' => 100,
        ]);

        $assignmentScore = AssignmentScore::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'score' => 85,
        ]);

        return compact(
            'academicYear',
            'semester',
            'schoolClass',
            'homeroom',
            'enrollment',
            'teachingAssignment',
            'schedule',
            'attendanceSession',
            'attendance',
            'assessmentComponent',
            'assignment',
            'assignmentScore',
            'subject',
        );
    }

    private function makeAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        foreach ([
            'ViewAny:SchoolClass',
            'ViewAny:HomeroomAssignment',
            'ViewAny:ClassEnrollment',
            'ViewAny:TeachingAssignment',
            'ViewAny:Schedule',
            'ViewAny:AttendanceSession',
            'ViewAny:Attendance',
            'ViewAny:AssessmentComponent',
            'ViewAny:Assignment',
            'ViewAny:AssignmentScore',
            'ViewAny:Subject',
            'ViewAny:GradeLevel',
            'ViewAny:Major',
            'ViewAny:Teacher',
        ] as $permissionName) {
            $role->givePermissionTo(Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]));
        }

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
