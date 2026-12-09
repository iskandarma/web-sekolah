<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_only_latest_three_published_news(): void
    {
        $category = Category::create([
            'name' => 'Prestasi',
            'slug' => 'prestasi',
        ]);

        foreach (range(1, 4) as $i) {
            News::create([
                'category_id' => $category->id,
                'title' => "Berita Terbit {$i}",
                'slug' => "berita-terbit-{$i}",
                'excerpt' => "Ringkasan berita {$i}",
                'content' => "<p>Konten berita {$i}</p>",
                'published_at' => now()->subDays(5 - $i),
                'is_published' => true,
            ]);
        }

        News::create([
            'category_id' => $category->id,
            'title' => 'Berita Draft',
            'slug' => 'berita-draft',
            'content' => '<p>Draft</p>',
            'published_at' => now(),
            'is_published' => false,
        ]);

        News::create([
            'category_id' => $category->id,
            'title' => 'Berita Terjadwal',
            'slug' => 'berita-terjadwal',
            'content' => '<p>Future</p>',
            'published_at' => now()->addDay(),
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Berita Terbit 4')
            ->assertSee('Berita Terbit 3')
            ->assertSee('Berita Terbit 2')
            ->assertDontSee('Berita Terbit 1')
            ->assertDontSee('Berita Draft')
            ->assertDontSee('Berita Terjadwal');
    }

    public function test_news_index_lists_published_news_with_category_filter_and_search(): void
    {
        $prestasi = Category::create(['name' => 'Prestasi', 'slug' => 'prestasi']);
        $akademik = Category::create(['name' => 'Akademik', 'slug' => 'akademik']);

        News::create([
            'category_id' => $prestasi->id,
            'title' => 'Juara Olimpiade Fisika',
            'slug' => 'juara-olimpiade-fisika',
            'excerpt' => 'Siswa meraih medali emas nasional.',
            'content' => '<p>Isi lengkap olimpiade</p>',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        News::create([
            'category_id' => $akademik->id,
            'title' => 'Kurikulum Robotika Baru',
            'slug' => 'kurikulum-robotika-baru',
            'excerpt' => 'Program belajar teknologi.',
            'content' => '<p>Isi lengkap robotika</p>',
            'published_at' => now(),
            'is_published' => true,
        ]);

        News::create([
            'category_id' => $akademik->id,
            'title' => 'Berita Belum Tayang',
            'slug' => 'berita-belum-tayang',
            'content' => '<p>Draft</p>',
            'is_published' => false,
        ]);

        $this->get(route('news.index'))
            ->assertStatus(200)
            ->assertSee('Juara Olimpiade Fisika')
            ->assertSee('Kurikulum Robotika Baru')
            ->assertDontSee('Berita Belum Tayang');

        $this->get(route('news.category', $prestasi->slug))
            ->assertStatus(200)
            ->assertSee('Juara Olimpiade Fisika')
            ->assertDontSee('Kurikulum Robotika Baru');

        $this->get(route('news.index', ['q' => 'Robotika']))
            ->assertStatus(200)
            ->assertSee('Kurikulum Robotika Baru')
            ->assertDontSee('Juara Olimpiade Fisika');

        $this->get('/berita/kategori/tidak-ada')->assertStatus(404);
    }

    public function test_news_index_paginates_after_nine_items(): void
    {
        $category = Category::create(['name' => 'Kegiatan', 'slug' => 'kegiatan']);

        foreach (range(1, 10) as $i) {
            $label = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            News::create([
                'category_id' => $category->id,
                'title' => "Artikel Nomor {$label}",
                'slug' => "artikel-nomor-{$label}",
                'content' => "<p>Konten {$label}</p>",
                'published_at' => now()->subDays(11 - $i),
                'is_published' => true,
            ]);
        }

        $this->get(route('news.index'))
            ->assertStatus(200)
            ->assertSee('Artikel Nomor 10')
            ->assertDontSee('Artikel Nomor 01');

        $this->get(route('news.index', ['page' => 2]))
            ->assertStatus(200)
            ->assertSee('Artikel Nomor 01');
    }

    public function test_news_show_displays_published_article_and_related_news_and_blocks_unpublished(): void
    {
        $category = Category::create(['name' => 'Prestasi', 'slug' => 'prestasi']);

        $main = News::create([
            'category_id' => $category->id,
            'title' => 'Artikel Utama',
            'slug' => 'artikel-utama',
            'excerpt' => 'Ringkasan utama',
            'content' => '<p>Isi lengkap artikel utama.</p>',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        News::create([
            'category_id' => $category->id,
            'title' => 'Artikel Terkait',
            'slug' => 'artikel-terkait',
            'content' => '<p>Konten terkait</p>',
            'published_at' => now()->subDays(2),
            'is_published' => true,
        ]);

        News::create([
            'category_id' => $category->id,
            'title' => 'Artikel Draft',
            'slug' => 'artikel-draft',
            'content' => '<p>Konten draft</p>',
            'published_at' => now(),
            'is_published' => false,
        ]);

        $this->get(route('news.show', $main->slug))
            ->assertStatus(200)
            ->assertSee('Artikel Utama')
            ->assertSee('Ringkasan utama')
            ->assertSee('Isi lengkap artikel utama.')
            ->assertSee('Artikel Terkait')
            ->assertSee('Prestasi');

        $this->get(route('news.show', 'artikel-draft'))->assertStatus(404);
        $this->get(route('news.show', 'tidak-ditemukan'))->assertStatus(404);
    }
}
