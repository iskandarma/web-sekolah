<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_only_latest_six_published_gallery_items(): void
    {
        foreach (range(1, 7) as $i) {
            $label = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Gallery::create([
                'title' => "Foto Kegiatan {$label}",
                'category' => 'Kegiatan',
                'image' => "images/gallery/upacara.jpg",
                'taken_at' => now()->subDays(10 - $i),
                'is_published' => true,
            ]);
        }

        Gallery::create([
            'title' => 'Foto Draft Tersembunyi',
            'category' => 'Kegiatan',
            'image' => 'images/gallery/kelas.jpg',
            'taken_at' => now(),
            'is_published' => false,
        ]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Foto Kegiatan 07')
            ->assertSee('Foto Kegiatan 02')
            ->assertDontSee('Foto Kegiatan 01')
            ->assertDontSee('Foto Draft Tersembunyi');
    }

    public function test_gallery_page_filters_by_category_and_search_and_hides_unpublished(): void
    {
        Gallery::create([
            'title' => 'Praktikum Kimia',
            'category' => 'Akademik',
            'image' => 'images/gallery/laboratorium.jpg',
            'description' => 'Siswa melakukan uji reaksi kimia.',
            'taken_at' => now()->subDay(),
            'is_published' => true,
        ]);

        Gallery::create([
            'title' => 'Turnamen Basket',
            'category' => 'Olahraga',
            'image' => 'images/gallery/olahraga.jpg',
            'description' => 'Pertandingan antar kelas.',
            'taken_at' => now(),
            'is_published' => true,
        ]);

        Gallery::create([
            'title' => 'Arsip Privat',
            'category' => 'Akademik',
            'image' => 'images/gallery/kelas.jpg',
            'is_published' => false,
        ]);

        $this->get(route('gallery.index'))
            ->assertStatus(200)
            ->assertSee('Praktikum Kimia')
            ->assertSee('Turnamen Basket')
            ->assertDontSee('Arsip Privat');

        $this->get(route('gallery.index', ['kategori' => 'Akademik']))
            ->assertStatus(200)
            ->assertSee('Praktikum Kimia')
            ->assertDontSee('Turnamen Basket');

        $this->get(route('gallery.index', ['q' => 'Basket']))
            ->assertStatus(200)
            ->assertSee('Turnamen Basket')
            ->assertDontSee('Praktikum Kimia');
    }

    public function test_gallery_page_paginates_after_twelve_items(): void
    {
        foreach (range(1, 13) as $i) {
            $label = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Gallery::create([
                'title' => "Dokumentasi {$label}",
                'category' => 'Fasilitas',
                'image' => 'images/gallery/perpustakaan.jpg',
                'taken_at' => now()->subDays(14 - $i),
                'is_published' => true,
            ]);
        }

        $this->get(route('gallery.index'))
            ->assertStatus(200)
            ->assertSee('Dokumentasi 13')
            ->assertDontSee('Dokumentasi 01');

        $this->get(route('gallery.index', ['page' => 2]))
            ->assertStatus(200)
            ->assertSee('Dokumentasi 01');
    }

    public function test_gallery_image_url_resolves_public_and_storage_paths(): void
    {
        $publicItem = new Gallery(['image' => 'images/gallery/kelas.jpg']);
        $storageItem = new Gallery(['image' => 'images/gallery/custom-upload.jpg']);

        $this->assertStringEndsWith('/images/gallery/kelas.jpg', $publicItem->image_url);
        $this->assertStringEndsWith('/storage/images/gallery/custom-upload.jpg', $storageItem->image_url);
    }

    public function test_admin_can_access_filament_gallery_pages(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->create();
        $gallery = Gallery::create([
            'title' => 'Pentas Seni Sekolah',
            'category' => 'Seni',
            'image' => 'images/gallery/seni-budaya.jpg',
            'taken_at' => now(),
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->get('/admin/galleries')
            ->assertStatus(200)
            ->assertSee('Pentas Seni Sekolah');

        $this->actingAs($user)
            ->get('/admin/galleries/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get("/admin/galleries/{$gallery->id}/edit")
            ->assertStatus(200)
            ->assertSee('Pentas Seni Sekolah');
    }
}
