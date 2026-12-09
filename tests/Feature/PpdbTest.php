<?php

namespace Tests\Feature;

use App\Models\PpdbRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PpdbTest extends TestCase
{
    use RefreshDatabase;

    public function test_ppdb_page_displays_form_with_hints(): void
    {
        $this->get(route('ppdb'))
            ->assertStatus(200)
            ->assertSee('Formulir Pendaftaran')
            ->assertSee('Tulis nama lengkap sesuai ijazah atau akta kelahiran (minimal 3 karakter).')
            ->assertSee('Gunakan email aktif yang belum pernah didaftarkan.')
            ->assertSee('Nomor WhatsApp atau telepon aktif (8–15 digit angka).')
            ->assertSee('Masukkan nama lengkap SMP/MTs asal calon siswa (minimal 3 karakter).');
    }

    public function test_applicant_can_submit_ppdb_registration(): void
    {
        $response = $this->post(route('ppdb.store'), [
            'name' => 'Ahmad Fauzan',
            'email' => 'Ahmad.Fauzan@Example.COM',
            'phone' => '081234567890',
            'origin_school' => 'SMP Negeri 1 Bandung',
            'message' => 'Berminat peminatan Robotika & AI',
        ]);

        $response->assertRedirect(route('ppdb') . '#form-ppdb')
            ->assertSessionHas('ppdb_success')
            ->assertSessionHas('ppdb_registration_number');

        $this->assertDatabaseHas('ppdb_registrations', [
            'name' => 'Ahmad Fauzan',
            'email' => 'ahmad.fauzan@example.com',
            'phone' => '081234567890',
            'origin_school' => 'SMP Negeri 1 Bandung',
            'status' => PpdbRegistration::STATUS_PENDING,
        ]);
    }

    public function test_applicant_cannot_register_twice_with_same_email(): void
    {
        PpdbRegistration::create([
            'name' => 'Siswa Pertama',
            'email' => 'siswa@example.com',
            'phone' => '081234567890',
            'origin_school' => 'SMPN 1',
        ]);

        $response = $this->from(route('ppdb'))->post(route('ppdb.store'), [
            'name' => 'Siswa Kedua',
            'email' => '  SISWA@example.com ',
            'phone' => '089876543210',
            'origin_school' => 'SMPN 2',
        ]);

        $response->assertRedirect(route('ppdb') . '#form-ppdb')
            ->assertSessionHasErrors(['email']);

        $this->assertDatabaseCount('ppdb_registrations', 1);
    }

    public function test_ppdb_registration_validates_required_and_phone_fields(): void
    {
        $response = $this->from(route('ppdb'))->post(route('ppdb.store'), [
            'name' => '',
            'email' => 'bukan-email',
            'phone' => 'abc',
            'origin_school' => '',
        ]);

        $response->assertRedirect(route('ppdb') . '#form-ppdb')
            ->assertSessionHasErrors(['name', 'email', 'phone', 'origin_school']);
    }

    public function test_ppdb_registration_enforces_length_and_phone_digit_rules(): void
    {
        $response = $this->from(route('ppdb'))->post(route('ppdb.store'), [
            'name' => 'Ab',
            'email' => 'valid@example.com',
            'phone' => '--------',
            'origin_school' => 'SD',
            'message' => str_repeat('a', 2001),
        ]);

        $response->assertRedirect(route('ppdb') . '#form-ppdb')
            ->assertSessionHasErrors(['name', 'phone', 'origin_school', 'message']);
    }

    public function test_admin_can_access_filament_ppdb_registration_pages(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->create();
        $registration = PpdbRegistration::create([
            'name' => 'Rania Azzahra',
            'email' => 'rania@example.com',
            'phone' => '081234567891',
            'origin_school' => 'SMPN 3 Bandung',
        ]);

        $this->actingAs($user)
            ->get('/admin/ppdb-registrations')
            ->assertStatus(200)
            ->assertSee('Rania Azzahra')
            ->assertSee($registration->registration_number);

        $this->actingAs($user)
            ->get('/admin/ppdb-registrations/create')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get("/admin/ppdb-registrations/{$registration->id}/edit")
            ->assertStatus(200)
            ->assertSee('Rania Azzahra');
    }
}
