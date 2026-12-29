<?php

namespace Tests\Feature;

use App\Models\GradeLevel;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\GradeLevelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeLevelSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_tingkat_kelas_x_xi_xii_secara_idempoten(): void
    {
        $this->seed(GradeLevelSeeder::class);
        $this->seed(GradeLevelSeeder::class);

        $this->assertDatabaseCount('grade_levels', 3);
        $this->assertSame(['X', 'XI', 'XII'], GradeLevel::query()->orderBy('id')->pluck('name')->all());
        $this->assertSame(0, GradeLevelSeeder::generate());
    }

    public function test_database_seeder_menyertakan_tingkat_kelas(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('grade_levels', 3);
        $this->assertDatabaseHas('grade_levels', ['name' => 'X']);
        $this->assertDatabaseHas('grade_levels', ['name' => 'XI']);
        $this->assertDatabaseHas('grade_levels', ['name' => 'XII']);
    }
}
