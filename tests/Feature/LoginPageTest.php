<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_menampilkan_landing_page_dan_tautan_ke_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sistem Pembayaran Pensiunan Jasa Marga');
        $response->assertSee('Cek Status Pembayaran');
        $response->assertSee('Masuk / Login');
        $response->assertSee('images/hero-pensiunan.png', false);
        $response->assertSee(route('login'), false);
    }

    public function test_halaman_login_dapat_diakses_dan_memuat_elemen_utama(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Username atau Email');
        $response->assertSee('Password');
        $response->assertSee('Masuk');
        $response->assertSee(route('login.attempt'), false);
        $response->assertSee('name="login"', false);
        $response->assertSee('name="password"', false);
        $response->assertDontSee('Login dengan Google');
        $response->assertDontSee('Belum punya akun?');
        $response->assertDontSee('Daftar di sini');
    }

    public function test_gagal_login_menampilkan_pesan_indonesia_dan_menjaga_old_identifier(): void
    {
        $response = $this->post(route('login.attempt'), [
            'login' => 'pensiunan@jasamarga.co.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'login' => 'Username/email atau password salah.',
        ]);
        $response->assertSessionHas('_old_input.login', 'pensiunan@jasamarga.co.id');
        $response->assertSessionMissing('_old_input.password');
    }

    public function test_halaman_login_menampilkan_alert_gagal_login_dari_stub(): void
    {
        $response = $this->followingRedirects()->post(route('login.attempt'), [
            'login' => 'hrd@jasamarga.co.id',
            'password' => 'salah',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Username/email atau password salah.');
        $response->assertSee('value="hrd@jasamarga.co.id"', false);
        $response->assertDontSee('value="salah"', false);
    }

    public function test_validasi_server_login_menggunakan_pesan_bahasa_indonesia(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login.attempt'), []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'login' => 'Username atau Email wajib diisi.',
            'password' => 'Password wajib diisi.',
        ]);
    }

    public function test_login_dibatasi_lima_per_menit_per_identifier_dan_ip(): void
    {
        $payload = [
            'login' => 'percobaan-batasi-'.uniqid().'@example.test',
            'password' => 'salah',
        ];

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.attempt'), $payload)
                ->assertRedirect(route('login'));
        }

        $this->from(route('login'))
            ->post(route('login.attempt'), $payload)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'login' => 'Terlalu banyak percobaan masuk. Coba lagi dalam 1 menit.',
            ]);
    }

    public function test_view_login_menampilkan_error_validasi_per_field_dari_server(): void
    {
        $view = $this->withViewErrors([
            'login' => 'Username atau Email wajib diisi.',
            'password' => 'Password wajib diisi.',
        ])->view('auth.login');

        $view->assertSee('Username atau Email wajib diisi.');
        $view->assertSee('Password wajib diisi.');
        $view->assertSee('is-invalid', false);
        $view->assertSee('aria-invalid="true"', false);
    }

    public function test_komponen_brand_logo_menampilkan_placeholder_jika_gambar_belum_ada(): void
    {
        $html = Blade::render('<x-brand-logo size="besar" src="images/tidak-ada.png" alt="Logo JM RetirePlan" />');

        $this->assertStringContainsString('Logo', $html);
        $this->assertStringContainsString('aria-label="Logo JM RetirePlan"', $html);
        $this->assertStringNotContainsString('<img', $html);
    }
}
