<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAndFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_and_contact_page_render_settings_contact_address_socials_and_embed_map(): void
    {
        Setting::create([
            'school_name' => 'SMK Negeri Nusantara',
            'address' => 'Jl. Merdeka Selatan No. 99, Surabaya',
            'phone' => '(031) 555-0199',
            'email' => 'humas@smknusantara.sch.id',
            'maps' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!12345" width="600" height="450"></iframe>',
            'facebook' => 'https://facebook.com/smknusantara',
            'instagram' => 'instagram.com/smknusantara',
            'youtube' => 'https://youtube.com/@smknusantara',
        ]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Jl. Merdeka Selatan No. 99, Surabaya')
            ->assertSee('(031) 555-0199')
            ->assertSee('humas@smknusantara.sch.id')
            ->assertSee('https://facebook.com/smknusantara')
            ->assertSee('https://instagram.com/smknusantara')
            ->assertSee('https://youtube.com/@smknusantara')
            ->assertDontSee('aria-label="Twitter"', false);

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Kontak Sekolah — SMK Negeri Nusantara')
            ->assertSee('Jl. Merdeka Selatan No. 99, Surabaya')
            ->assertSee('(031) 555-0199')
            ->assertSee('humas@smknusantara.sch.id')
            ->assertSee('https://facebook.com/smknusantara')
            ->assertSee('https://instagram.com/smknusantara')
            ->assertSee('https://youtube.com/@smknusantara')
            ->assertSee('https://www.google.com/maps/embed?pb=!1m18!12345');
    }

    public function test_contact_page_renders_external_link_for_non_embed_map_url(): void
    {
        Setting::create([
            'school_name' => 'SMA Harapan Bangsa',
            'maps' => 'https://maps.app.goo.gl/abc123',
        ]);

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Buka di Google Maps')
            ->assertSee('https://maps.app.goo.gl/abc123')
            ->assertDontSee('<iframe', false);
    }

    public function test_footer_and_contact_page_fallback_to_config_when_settings_empty(): void
    {
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee(config('school.address'))
            ->assertSee(config('school.phone'))
            ->assertSee(config('school.email'));

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee(config('school.address'))
            ->assertSee(config('school.phone'))
            ->assertSee(config('school.email'));
    }
}
