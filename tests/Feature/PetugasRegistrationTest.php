<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_registrasi_petugas_dapat_diakses(): void
    {
        $response = $this->get('/portal-khusus/registrasi-petugas');
        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Akun Petugas');
        $response->assertSee('Pengurus Kampung');
        $response->assertSee('Mantri Hewan');
    }

    public function test_registrasi_gagal_jika_kode_akses_salah(): void
    {
        $response = $this->post('/portal-khusus/registrasi-petugas', [
            'role' => 'pengurus_kampung',
            'name' => 'Pengurus Baru',
            'email' => 'pengurusbaru@example.com',
            'no_telepon' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'kode_akses' => 'KODE_SALAH',
        ]);

        $response->assertSessionHasErrors('kode_akses');
        $this->assertDatabaseMissing('users', ['email' => 'pengurusbaru@example.com']);
    }

    public function test_registrasi_pengurus_kampung_berhasil(): void
    {
        $response = $this->post('/portal-khusus/registrasi-petugas', [
            'role' => 'pengurus_kampung',
            'name' => 'Bapak Kepala Dusun',
            'email' => 'kadus@sukamaju.id',
            'no_telepon' => '081299998888',
            'alamat' => 'Balai Kampung Suka Maju',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'kode_akses' => 'SUKAMAJU2026',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'kadus@sukamaju.id',
            'role' => 'pengurus_kampung',
            'status_verifikasi' => 'terverifikasi',
        ]);
    }

    public function test_registrasi_mantri_hewan_berhasil(): void
    {
        $response = $this->post('/portal-khusus/registrasi-petugas', [
            'role' => 'mantri_hewan',
            'name' => 'Drh. Bambang Tri',
            'email' => 'drh.bambang@sukamaju.id',
            'no_telepon' => '081377776666',
            'alamat' => 'Puskeswan Distrik',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'kode_akses' => 'SUKAMAJU2026',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'drh.bambang@sukamaju.id',
            'role' => 'mantri_hewan',
            'status_verifikasi' => 'terverifikasi',
        ]);
    }

    public function test_alias_internal_redirect_ke_portal_khusus(): void
    {
        $response = $this->get('/internal/register-petugas');
        $response->assertRedirect('/portal-khusus/registrasi-petugas');
    }
}

