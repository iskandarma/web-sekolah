<?php

namespace Tests\Feature;

use App\Models\AcademicProgram;
use App\Models\Achievement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicAndAchievementTest extends TestCase
{
    use RefreshDatabase;

    public function test_academic_page_displays_published_programs_with_category_and_search_filters(): void
    {
        AcademicProgram::create([
            'name' => 'Peminatan MIPA',
            'slug' => 'peminatan-mipa',
            'category' => 'Peminatan',
            'icon' => 'flask',
            'description' => 'Penguatan matematika dan sains.',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        AcademicProgram::create([
            'name' => 'Robotika & AI',
            'slug' => 'robotika-ai',
            'category' => 'Program Unggulan',
            'icon' => 'cpu',
            'description' => 'Pemrograman dan kecerdasan artifisial.',
            'sort_order' => 2,
            'is_published' => true,
        ]);

        AcademicProgram::create([
            'name' => 'Program Internal',
            'slug' => 'program-internal',
            'category' => 'Peminatan',
            'description' => 'Tidak dipublikasikan.',
            'is_published' => false,
        ]);

        $this->get(route('academic'))
            ->assertStatus(200)
            ->assertSee('Peminatan MIPA')
            ->assertSee('Robotika & AI')
            ->assertDontSee('Program Internal');

        $this->get(route('academic', ['kategori' => 'Program Unggulan']))
            ->assertStatus(200)
            ->assertSee('Robotika & AI')
            ->assertDontSee('Peminatan MIPA');

        $this->get(route('academic', ['q' => 'matematika']))
            ->assertStatus(200)
            ->assertSee('Peminatan MIPA')
            ->assertDontSee('Robotika & AI');
    }

    public function test_academic_show_displays_program_details_and_blocks_unpublished(): void
    {
        $program = AcademicProgram::create([
            'name' => 'Bahasa & Budaya',
            'slug' => 'bahasa-dan-budaya',
            'category' => 'Peminatan',
            'icon' => 'book',
            'description' => 'Penguatan literasi dan bahasa asing.',
            'content' => '<p>Kurikulum mencakup Bahasa Inggris lanjutan dan jurnalistik.</p>',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        AcademicProgram::create([
            'name' => 'Peminatan IPS',
            'slug' => 'peminatan-ips',
            'category' => 'Peminatan',
            'description' => 'Studi ekonomi dan sosial.',
            'sort_order' => 2,
            'is_published' => true,
        ]);

        $draft = AcademicProgram::create([
            'name' => 'Draft Program',
            'slug' => 'draft-program',
            'description' => 'Draft.',
            'is_published' => false,
        ]);

        $this->get(route('academic.show', $program->slug))
            ->assertStatus(200)
            ->assertSee('Bahasa & Budaya')
            ->assertSee('Kurikulum mencakup Bahasa Inggris lanjutan dan jurnalistik.')
            ->assertSee('Peminatan IPS');

        $this->get(route('academic.show', $draft->slug))->assertStatus(404);
        $this->get(route('academic.show', 'tidak-ada'))->assertStatus(404);
    }

    public function test_achievements_page_displays_published_items_and_filters_by_level_year_and_search(): void
    {
        Achievement::create([
            'title' => 'Medali Emas OSN Fisika',
            'slug' => 'medali-emas-osn-fisika',
            'student_name' => 'Rania Azzahra',
            'level' => 'Nasional',
            'category' => 'Akademik',
            'year' => 2026,
            'organizer' => 'Puspresnas',
            'is_published' => true,
        ]);

        Achievement::create([
            'title' => 'Juara 1 Robotika Line Follower',
            'slug' => 'juara-1-robotika',
            'student_name' => 'Tim Cendekia Robotics',
            'level' => 'Provinsi',
            'category' => 'Teknologi',
            'year' => 2025,
            'is_published' => true,
        ]);

        Achievement::create([
            'title' => 'Prestasi Draft',
            'slug' => 'prestasi-draft',
            'student_name' => 'Anonim',
            'level' => 'Nasional',
            'year' => 2026,
            'is_published' => false,
        ]);

        $this->get(route('achievements'))
            ->assertStatus(200)
            ->assertSee('Medali Emas OSN Fisika')
            ->assertSee('Juara 1 Robotika Line Follower')
            ->assertDontSee('Prestasi Draft');

        $this->get(route('achievements', ['tingkat' => 'Nasional']))
            ->assertStatus(200)
            ->assertSee('Medali Emas OSN Fisika')
            ->assertDontSee('Juara 1 Robotika Line Follower');

        $this->get(route('achievements', ['tahun' => 2025]))
            ->assertStatus(200)
            ->assertSee('Juara 1 Robotika Line Follower')
            ->assertDontSee('Medali Emas OSN Fisika');

        $this->get(route('achievements', ['q' => 'Rania']))
            ->assertStatus(200)
            ->assertSee('Medali Emas OSN Fisika')
            ->assertDontSee('Juara 1 Robotika Line Follower');
    }

    public function test_admin_can_access_filament_academic_and_achievement_pages(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->create();

        $program = AcademicProgram::create([
            'name' => 'Kelas Riset',
            'slug' => 'kelas-riset',
            'description' => 'Pembinaan karya ilmiah remaja.',
            'is_published' => true,
        ]);

        $achievement = Achievement::create([
            'title' => 'Juara Debat Nasional',
            'slug' => 'juara-debat-nasional',
            'student_name' => 'Tim Debat',
            'level' => 'Nasional',
            'year' => 2026,
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->get('/admin/academic-programs')
            ->assertStatus(200)
            ->assertSee('Kelas Riset');

        $this->actingAs($user)
            ->get('/admin/academic-programs/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get("/admin/academic-programs/{$program->id}/edit")
            ->assertStatus(200)
            ->assertSee('Kelas Riset');

        $this->actingAs($user)
            ->get('/admin/achievements')
            ->assertStatus(200)
            ->assertSee('Juara Debat Nasional');

        $this->actingAs($user)
            ->get('/admin/achievements/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get("/admin/achievements/{$achievement->id}/edit")
            ->assertStatus(200)
            ->assertSee('Juara Debat Nasional');
    }
}
