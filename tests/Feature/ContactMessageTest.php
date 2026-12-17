<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_displays_form_with_store_action_and_hints(): void
    {
        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Kirim Pesan')
            ->assertSee(route('contact.store'), false)
            ->assertSee('Masukkan nama lengkap Anda (minimal 3 karakter).')
            ->assertSee('Tuliskan pertanyaan, saran, atau keperluan Anda (minimal 10 karakter).');
    }

    public function test_visitor_can_submit_contact_message_and_save_to_database(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'Budi.Santoso@Example.COM',
            'phone' => '081234567890',
            'message' => 'Mohon informasi mengenai jadwal kunjungan sekolah.',
        ]);

        $response->assertRedirect(route('contact') . '#form-kontak')
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'phone' => '081234567890',
            'message' => 'Mohon informasi mengenai jadwal kunjungan sekolah.',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);
    }

    public function test_visitor_can_submit_multiple_messages_without_optional_phone(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '',
            'message' => 'Pertanyaan pertama mengenai ekstrakurikuler.',
        ])->assertRedirect(route('contact') . '#form-kontak');

        $this->post(route('contact.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '',
            'message' => 'Pertanyaan kedua mengenai jadwal daftar ulang.',
        ])->assertRedirect(route('contact') . '#form-kontak');

        $this->assertDatabaseCount('contact_messages', 2);
    }

    public function test_contact_message_validates_fields(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Ab',
            'email' => 'salah-format',
            'phone' => '--------',
            'message' => 'Pendek',
        ]);

        $response->assertRedirect(route('contact') . '#form-kontak')
            ->assertSessionHasErrors(['name', 'email', 'phone', 'message']);
    }

    public function test_admin_can_access_filament_contact_message_pages(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->create();
        $message = ContactMessage::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'phone' => '081298765432',
            'message' => 'Apakah tersedia jalur prestasi non-akademik?',
        ]);

        $this->actingAs($user)
            ->get('/admin/contact-messages')
            ->assertStatus(200)
            ->assertSee('Dewi Lestari');

        $this->actingAs($user)
            ->get('/admin/contact-messages/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get("/admin/contact-messages/{$message->id}/edit")
            ->assertStatus(200)
            ->assertSee('Dewi Lestari');
    }
}
