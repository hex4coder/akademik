<?php

namespace Tests\Feature;

use App\Models\GradeLevel;
use App\Models\Major;
use App\Models\Subject;
use Database\Seeders\MajorSeeder;
use Database\Seeders\SubjectSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_kode_mata_pelajaran_harus_unik(): void
    {
        Subject::factory()->create(['code' => 'MTK']);

        $this->expectException(QueryException::class);

        Subject::factory()->create(['code' => 'MTK']);
    }

    public function test_mata_pelajaran_bisa_dibatasi_ke_tingkat_dan_jurusan_tertentu(): void
    {
        $gradeLevel = GradeLevel::create(['name' => 'XI']);
        $major = Major::create([
            'code' => 'TJKT',
            'name' => 'Teknik Jaringan Komputer dan Telekomunikasi',
        ]);

        $subject = Subject::factory()
            ->forGrade($gradeLevel)
            ->forMajor($major)
            ->create();

        $this->assertTrue($subject->gradeLevel->is($gradeLevel));
        $this->assertTrue($subject->major->is($major));
        $this->assertTrue($gradeLevel->subjects->contains($subject));
        $this->assertTrue($major->subjects->contains($subject));
    }

    public function test_seeder_mengisi_mapel_umum_dan_kejuruan_per_tingkat_serta_idempoten(): void
    {
        $gradeX = GradeLevel::create(['name' => 'X']);
        $gradeXI = GradeLevel::create(['name' => 'XI']);
        $gradeXII = GradeLevel::create(['name' => 'XII']);

        Major::create(['code' => 'DKV', 'name' => 'Desain Komunikasi Visual']);
        $majorTjkt = Major::create(['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer']);
        $majorMplb = Major::create(['code' => 'MPLB', 'name' => 'Manajemen Perkantoran']);

        $this->seed(SubjectSeeder::class);
        $this->seed(SubjectSeeder::class);

        $this->assertSame(56, Subject::count());

        $this->assertNull(Subject::where('code', 'MTK')->first()->grade_level_id);
        $this->assertSame($gradeX->id, Subject::where('code', 'INF')->first()->grade_level_id);
        $this->assertSame($gradeX->id, Subject::where('code', 'DDPK-DKV-X')->first()->grade_level_id);

        $mkkTjktXi = Subject::where('code', 'MKK-TJKT-XI')->firstOrFail();
        $this->assertSame($gradeXI->id, $mkkTjktXi->grade_level_id);
        $this->assertSame($majorTjkt->id, $mkkTjktXi->major_id);

        $kikMplbXii = Subject::where('code', 'KIK-MPLB-XII')->firstOrFail();
        $this->assertSame($gradeXII->id, $kikMplbXii->grade_level_id);
        $this->assertSame($majorMplb->id, $kikMplbXii->major_id);
        $this->assertSame('Mapel Kreatifitas, Inovasi dan Kewirausahaan', $kikMplbXii->name);
    }

    public function test_seeder_mengenerate_tingkat_kelas_dan_jurusan_bila_belum_ada(): void
    {
        $this->assertDatabaseCount('grade_levels', 0);
        $this->assertDatabaseCount('majors', 0);

        $this->seed(SubjectSeeder::class);

        $this->assertDatabaseCount('grade_levels', 3);
        $this->assertDatabaseCount('majors', 7);
        $this->assertDatabaseCount('subjects', 56);
    }

    public function test_seeder_mengisi_ddpk_x_dan_mkk_mp_kik_xi_xii_untuk_setiap_jurusan(): void
    {
        $gradeIds = [];
        foreach (['X', 'XI', 'XII'] as $gradeName) {
            $gradeIds[$gradeName] = GradeLevel::create(['name' => $gradeName])->id;
        }

        $this->seed(MajorSeeder::class);
        $this->seed(SubjectSeeder::class);
        $this->seed(SubjectSeeder::class);

        $majorIds = Major::query()->pluck('id', 'code');
        $this->assertCount(7, $majorIds);
        // 7 mapel umum + 7 jurusan × (1 DDPK kelas X + 3 mapel × 2 tingkat XI/XII)
        $this->assertSame(7 + (7 * 7), Subject::count());

        foreach ($majorIds as $majorCode => $majorId) {
            $ddpk = Subject::where('code', "DDPK-{$majorCode}-X")->firstOrFail();
            $this->assertSame('Dasar-dasar Program Keahlian', $ddpk->name);
            $this->assertSame($gradeIds['X'], $ddpk->grade_level_id);
            $this->assertSame($majorId, $ddpk->major_id);

            foreach (['XI', 'XII'] as $gradeName) {
                foreach (['MKK', 'MP', 'KIK'] as $kind) {
                    $subject = Subject::where('code', "{$kind}-{$majorCode}-{$gradeName}")->firstOrFail();
                    $this->assertSame($gradeIds[$gradeName], $subject->grade_level_id);
                    $this->assertSame($majorId, $subject->major_id);
                }
            }
        }
    }

    public function test_seeder_memperbarui_kode_mapel_dasar_lama_ke_format_ddpk(): void
    {
        GradeLevel::create(['name' => 'X']);
        $major = Major::create(['code' => 'TJKT', 'name' => 'Teknik Jaringan Komputer dan Telekomunikasi']);

        $legacy = Subject::create([
            'code' => 'TJKT01',
            'name' => 'Dasar Teknik Komputer dan Jaringan',
            'grade_level_id' => GradeLevel::where('name', 'X')->value('id'),
            'major_id' => $major->id,
        ]);

        $this->seed(SubjectSeeder::class);

        $this->assertDatabaseMissing('subjects', ['code' => 'TJKT01']);
        $this->assertDatabaseHas('subjects', [
            'id' => $legacy->id,
            'code' => 'DDPK-TJKT-X',
            'name' => 'Dasar-dasar Program Keahlian',
            'grade_level_id' => $legacy->grade_level_id,
            'major_id' => $major->id,
        ]);
    }
}
