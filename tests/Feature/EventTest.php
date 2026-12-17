<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_only_earliest_four_upcoming_published_events(): void
    {
        foreach (range(1, 5) as $i) {
            Event::create([
                'title' => "Agenda Mendatang {$i}",
                'slug' => "agenda-mendatang-{$i}",
                'event_date' => now()->addDays($i),
                'time_range' => '08.00 – 12.00 WIB',
                'location' => 'Aula Utama',
                'description' => "Deskripsi agenda {$i}",
                'is_published' => true,
            ]);
        }

        Event::create([
            'title' => 'Agenda Lampau',
            'slug' => 'agenda-lampau',
            'event_date' => now()->subDays(2),
            'is_published' => true,
        ]);

        Event::create([
            'title' => 'Agenda Draft',
            'slug' => 'agenda-draft',
            'event_date' => now()->addDay(),
            'is_published' => false,
        ]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Agenda Mendatang 1')
            ->assertSee('Agenda Mendatang 4')
            ->assertDontSee('Agenda Mendatang 5')
            ->assertDontSee('Agenda Lampau')
            ->assertDontSee('Agenda Draft');
    }

    public function test_events_index_filters_upcoming_past_and_search(): void
    {
        Event::create([
            'title' => 'Open House Sekolah',
            'slug' => 'open-house-sekolah',
            'event_date' => now()->addDays(3),
            'time_range' => '08.00 – 12.00 WIB',
            'location' => 'Aula Utama',
            'description' => 'Pengenalan program sekolah.',
            'is_published' => true,
        ]);

        Event::create([
            'title' => 'Pentas Seni Nusantara',
            'slug' => 'pentas-seni-nusantara',
            'event_date' => now()->subDays(5),
            'time_range' => '15.00 – 20.00 WIB',
            'location' => 'Lapangan Sekolah',
            'description' => 'Festival budaya siswa.',
            'is_published' => true,
        ]);

        Event::create([
            'title' => 'Agenda Internal Rahasia',
            'slug' => 'agenda-internal-rahasia',
            'event_date' => now()->addDays(2),
            'is_published' => false,
        ]);

        $this->get(route('events.index'))
            ->assertStatus(200)
            ->assertSee('Open House Sekolah')
            ->assertSee('Pentas Seni Nusantara')
            ->assertDontSee('Agenda Internal Rahasia');

        $this->get(route('events.index', ['status' => 'upcoming']))
            ->assertStatus(200)
            ->assertSee('Open House Sekolah')
            ->assertDontSee('Pentas Seni Nusantara');

        $this->get(route('events.index', ['status' => 'past']))
            ->assertStatus(200)
            ->assertSee('Pentas Seni Nusantara')
            ->assertDontSee('Open House Sekolah');

        $this->get(route('events.index', ['q' => 'Lapangan']))
            ->assertStatus(200)
            ->assertSee('Pentas Seni Nusantara')
            ->assertDontSee('Open House Sekolah');
    }

    public function test_events_index_paginates_after_eight_items(): void
    {
        foreach (range(1, 9) as $i) {
            $label = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Event::create([
                'title' => "Kegiatan Sekolah {$label}",
                'slug' => "kegiatan-sekolah-{$label}",
                'event_date' => now()->addDays($i),
                'is_published' => true,
            ]);
        }

        $this->get(route('events.index'))
            ->assertStatus(200)
            ->assertSee('Kegiatan Sekolah 09')
            ->assertDontSee('Kegiatan Sekolah 01');

        $this->get(route('events.index', ['page' => 2]))
            ->assertStatus(200)
            ->assertSee('Kegiatan Sekolah 01');
    }

    public function test_event_show_displays_published_event_and_blocks_unpublished(): void
    {
        $event = Event::create([
            'title' => 'Workshop Persiapan Kuliah',
            'slug' => 'workshop-persiapan-kuliah',
            'event_date' => now()->addDays(7),
            'time_range' => '09.00 – 14.00 WIB',
            'location' => 'Ruang Multimedia',
            'description' => 'Pendampingan pemilihan jurusan kuliah.',
            'content' => '<p>Materi disampaikan oleh tim BK dan alumni.</p>',
            'is_published' => true,
        ]);

        Event::create([
            'title' => 'Agenda Lainnya',
            'slug' => 'agenda-lainnya',
            'event_date' => now()->addDays(10),
            'is_published' => true,
        ]);

        $draft = Event::create([
            'title' => 'Agenda Draft',
            'slug' => 'agenda-draft-detail',
            'event_date' => now()->addDays(2),
            'is_published' => false,
        ]);

        $this->get(route('events.show', $event->slug))
            ->assertStatus(200)
            ->assertSee('Workshop Persiapan Kuliah')
            ->assertSee('09.00 – 14.00 WIB')
            ->assertSee('Ruang Multimedia')
            ->assertSee('Materi disampaikan oleh tim BK dan alumni.')
            ->assertSee('Agenda Lainnya');

        $this->get(route('events.show', (string) $event->id))
            ->assertStatus(200)
            ->assertSee('Workshop Persiapan Kuliah');

        $this->get(route('events.show', $draft->slug))->assertStatus(404);
        $this->get(route('events.show', (string) $draft->id))->assertStatus(404);
        $this->get(route('events.show', 'tidak-ada'))->assertStatus(404);
    }

    public function test_admin_can_access_filament_event_pages(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Kompetisi Sains',
            'slug' => 'kompetisi-sains',
            'event_date' => now()->addDays(4),
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->get('/admin/events')
            ->assertStatus(200)
            ->assertSee('Kompetisi Sains');

        $this->actingAs($user)
            ->get('/admin/events/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get("/admin/events/{$event->id}/edit")
            ->assertStatus(200)
            ->assertSee('Kompetisi Sains');
    }
}
