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
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertDontSee('Login dengan Google');
        $response->assertDontSee('Belum punya akun?');
        $response->assertDontSee('Daftar di sini');
    }

    public function test_stub_post_login_kembali_dengan_error_login_dan_menjaga_old_email(): void
    {
        $response = $this->post(route('login.attempt'), [
            'email' => 'pensiunan@jasamarga.co.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'login' => 'Username atau password salah',
        ]);
        $response->assertSessionHas('_old_input.email', 'pensiunan@jasamarga.co.id');
        $response->assertSessionMissing('_old_input.password');
    }

    public function test_halaman_login_menampilkan_alert_gagal_login_dari_stub(): void
    {
        $response = $this->followingRedirects()->post(route('login.attempt'), [
            'email' => 'hrd@jasamarga.co.id',
            'password' => 'salah',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Username atau password salah');
        $response->assertSee('value="hrd@jasamarga.co.id"', false);
        $response->assertDontSee('value="salah"', false);
    }

    public function test_view_login_menampilkan_error_validasi_per_field_dari_server(): void
    {
        $view = $this->withViewErrors([
            'email' => 'Identitas wajib diisi.',
            'password' => 'Password wajib diisi.',
        ])->view('auth.login');

        $view->assertSee('Identitas wajib diisi.');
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
