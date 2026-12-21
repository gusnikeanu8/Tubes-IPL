<?php

namespace Tests\Feature;

use App\Models\AturanPerhitungan;
use App\Models\GajiPensiun;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Models\RekapPencairan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PensiunanModuleTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleData(): array
    {
        $hrd = User::query()->create([
            'nama' => 'Bunga Cempaka',
            'email' => 'bunga.hrd@example.com',
            'password' => Hash::make('password123'),
            'role' => 'hrd',
        ]);

        $keuangan = User::query()->create([
            'nama' => 'Dinda Anggraini',
            'email' => 'dinda.keuangan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'keuangan',
        ]);

        $userBambang = User::query()->create([
            'nama' => 'Bambang Wijaya',
            'email' => 'bambang@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $userSiti = User::query()->create([
            'nama' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $pensiunanBambang = Pensiunan::query()->create([
            'nip' => '198501001',
            'nama' => 'Bambang Wijaya',
            'golongan' => 'IV/a',
            'tanggal_masuk' => '1987-01-01',
            'tanggal_pensiunan' => '2020-01-01',
            'status' => 'Aktif',
            'nama_bank' => 'Bank Mandiri',
            'nomor_rekening' => '1000000001',
            'nama_pemilik_rekening' => 'Bambang Wijaya',
            'id_user' => $userBambang->id,
            'id_hrd' => $hrd->id,
        ]);

        $pensiunanSiti = Pensiunan::query()->create([
            'nip' => '198501002',
            'nama' => 'Siti Rahmawati',
            'golongan' => 'III/d',
            'tanggal_masuk' => '1989-03-01',
            'tanggal_pensiunan' => '2021-03-01',
            'status' => 'Aktif',
            'nama_bank' => 'BRI',
            'nomor_rekening' => '1000000002',
            'nama_pemilik_rekening' => 'Siti Rahmawati',
            'id_user' => $userSiti->id,
            'id_hrd' => $hrd->id,
        ]);

        $gajiBambang = GajiPensiun::query()->create([
            'nip' => $pensiunanBambang->nip,
            'jabatan' => 'Kepala Grup Senior',
            'pokok' => '25000000.00',
            'tunjangan' => '10000000.00',
            'total' => '35000000.00',
        ]);

        $gajiSiti = GajiPensiun::query()->create([
            'nip' => $pensiunanSiti->nip,
            'jabatan' => 'Kepala Grup',
            'pokok' => '22000000.00',
            'tunjangan' => '8000000.00',
            'total' => '30000000.00',
        ]);

        $aturan = AturanPerhitungan::query()->create([
            'min_bulan' => 288,
            'max_bulan' => null,
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        $hitungBambang = PerhitunganPensiun::query()->create([
            'nip' => $pensiunanBambang->nip,
            'id_gaji' => $gajiBambang->id_gaji,
            'id_aturan' => $aturan->id_aturan,
            'id_keuangan' => $keuangan->id,
            'tanggal' => '2026-11-29 19:09:59',
            'masa_kerja' => 396,
            'masa_kerja_bulat' => 33,
            'total_upah' => '35000000.00',
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'up' => '630000000.00',
            'upmk' => '350000000.00',
            'total' => '980000000.00',
        ]);

        $hitungSiti = PerhitunganPensiun::query()->create([
            'nip' => $pensiunanSiti->nip,
            'id_gaji' => $gajiSiti->id_gaji,
            'id_aturan' => $aturan->id_aturan,
            'id_keuangan' => $keuangan->id,
            'tanggal' => '2026-11-29 19:09:59',
            'masa_kerja' => 384,
            'masa_kerja_bulat' => 32,
            'total_upah' => '30000000.00',
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'up' => '540000000.00',
            'upmk' => '300000000.00',
            'total' => '840000000.00',
        ]);

        $rekapBambang = RekapPencairan::query()->create([
            'nip' => $pensiunanBambang->nip,
            'id_perhitungan' => $hitungBambang->id_perhitungan,
            'periode_bulan' => '2026-11',
            'tanggal_disetujui' => '2026-11-29',
            'jumlah' => '980000000.00',
            'status' => RekapPencairan::STATUS_DIEKSPOR,
            'tanggal_ekspor' => '2026-11-30 09:30:00',
            'id_keuangan' => $keuangan->id,
        ]);

        $rekapSiti = RekapPencairan::query()->create([
            'nip' => $pensiunanSiti->nip,
            'id_perhitungan' => $hitungSiti->id_perhitungan,
            'periode_bulan' => '2026-11',
            'tanggal_disetujui' => '2026-11-29',
            'jumlah' => '840000000.00',
            'status' => RekapPencairan::STATUS_DIEKSPOR,
            'tanggal_ekspor' => '2026-11-30 09:30:00',
            'id_keuangan' => $keuangan->id,
        ]);

        return compact(
            'hrd',
            'keuangan',
            'userBambang',
            'userSiti',
            'pensiunanBambang',
            'pensiunanSiti',
            'gajiBambang',
            'gajiSiti',
            'aturan',
            'hitungBambang',
            'hitungSiti',
            'rekapBambang',
            'rekapSiti',
        );
    }

    public function test_login_pensiunan_diarahkan_ke_dashboard_pensiunan(): void
    {
        $this->seedSampleData();

        $response = $this->post(route('login.attempt'), [
            'login' => '198501001',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard.pensiunan'));
        $this->assertAuthenticated();
    }

    public function test_login_pensiunan_mendukung_nip_dan_login_staf_tetap_mendukung_email(): void
    {
        $data = $this->seedSampleData();

        $pensiunanResponse = $this->post(route('login.attempt'), [
            'login' => $data['pensiunanBambang']->nip,
            'password' => 'password123',
        ]);

        $pensiunanResponse->assertRedirect(route('dashboard.pensiunan'));
        $this->assertAuthenticatedAs($data['userBambang']);

        auth()->logout();

        $pensiunanEmailResponse = $this->post(route('login.attempt'), [
            'login' => $data['userBambang']->email,
            'password' => 'password123',
        ]);

        $pensiunanEmailResponse->assertRedirect(route('login'));
        $pensiunanEmailResponse->assertSessionHasErrors([
            'login' => 'Username/email atau password salah.',
        ]);

        $staffResponse = $this->post(route('login.attempt'), [
            'login' => $data['hrd']->email,
            'password' => 'password123',
        ]);

        $staffResponse->assertRedirect(route('dashboard.hrd'));
        $this->assertAuthenticatedAs($data['hrd']);
    }

    public function test_tamu_tidak_dapat_mengakses_rute_pensiunan(): void
    {
        $this->get(route('dashboard.pensiunan'))->assertRedirect(route('login'));
        $this->get(route('pensiunan.perhitungan'))->assertRedirect(route('login'));
        $this->get(route('pensiunan.histori'))->assertRedirect(route('login'));
        $this->get(route('pensiunan.profil'))->assertRedirect(route('login'));
    }

    public function test_hak_akses_role_dibatasi_dengan_ketat(): void
    {
        $data = $this->seedSampleData();

        $this->actingAs($data['userBambang'])
            ->get(route('dashboard.hrd'))
            ->assertForbidden();

        $this->actingAs($data['userBambang'])
            ->get(route('dashboard.keuangan'))
            ->assertForbidden();

        $this->actingAs($data['hrd'])
            ->get(route('dashboard.pensiunan'))
            ->assertForbidden();

        $this->actingAs($data['keuangan'])
            ->get(route('pensiunan.histori'))
            ->assertForbidden();
    }

    public function test_dashboard_pensiunan_menampilkan_data_milik_sendiri_dan_tidak_bocor(): void
    {
        $data = $this->seedSampleData();

        $response = $this->actingAs($data['userBambang'])
            ->get(route('dashboard.pensiunan'));

        $response->assertOk();
        $response->assertSee('Bambang Wijaya');
        $response->assertSee('198501001');
        $response->assertSee('Rp 980.000.000');
        $response->assertSee('November 2026');
        $response->assertSee('Diekspor ke Pusat');
        $response->assertSee('Bank Mandiri');
        $response->assertDontSee('Siti Rahmawati');
        $response->assertDontSee('Rp 840.000.000');
    }

    public function test_halaman_rincian_perhitungan_menampilkan_rumus_gaji_dan_aturan(): void
    {
        $data = $this->seedSampleData();

        $response = $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.perhitungan'));

        $response->assertOk();
        $response->assertSee('Rincian Perhitungan UP');
        $response->assertSee('Kepala Grup Senior');
        $response->assertSee('Rp 25.000.000');
        $response->assertSee('Rp 10.000.000');
        $response->assertSee('Rp 630.000.000');
        $response->assertSee('Rp 350.000.000');
        $response->assertSee('33 tahun');
    }

    public function test_halaman_status_pencairan_dan_detail_menolak_akses_ke_pensiunan_lain(): void
    {
        $data = $this->seedSampleData();

        $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.histori'))
            ->assertOk()
            ->assertSee('November 2026')
            ->assertSee('Rp 980.000.000')
            ->assertDontSee('Rp 840.000.000');

        $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.histori.show', $data['rekapBambang']->id_pencairan))
            ->assertOk()
            ->assertSee('Rincian Persetujuan Pencairan')
            ->assertSee('Dinda Anggraini');

        $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.histori.show', $data['rekapSiti']->id_pencairan))
            ->assertForbidden();
    }

    public function test_halaman_status_pencairan_mendukung_filter_status_dan_pencarian(): void
    {
        $data = $this->seedSampleData();

        $hitungBaru = PerhitunganPensiun::query()->create([
            'nip' => $data['pensiunanBambang']->nip,
            'id_gaji' => $data['gajiBambang']->id_gaji,
            'id_aturan' => $data['aturan']->id_aturan,
            'id_keuangan' => $data['keuangan']->id,
            'tanggal' => '2026-12-01 10:00:00',
            'masa_kerja' => 396,
            'masa_kerja_bulat' => 33,
            'total_upah' => '35000000.00',
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'up' => '630000000.00',
            'upmk' => '350000000.00',
            'total' => '980000000.00',
        ]);

        RekapPencairan::query()->create([
            'nip' => $data['pensiunanBambang']->nip,
            'id_perhitungan' => $hitungBaru->id_perhitungan,
            'periode_bulan' => '2026-12',
            'tanggal_disetujui' => '2026-12-01',
            'jumlah' => '980000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);

        $response = $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.histori', ['status' => 'disetujui', 'q' => '2026-12']));

        $response->assertOk();
        $response->assertSee('Desember 2026');
        $response->assertDontSee('November 2026');
    }

    public function test_halaman_status_pencairan_menampilkan_pesan_jika_belum_ada_data(): void
    {
        $userKosong = User::query()->create([
            'nama' => 'Citra Lestari',
            'email' => 'citra@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        Pensiunan::query()->create([
            'nip' => '198501010',
            'nama' => 'Citra Lestari',
            'golongan' => 'III/a',
            'tanggal_masuk' => '1999-06-01',
            'tanggal_pensiunan' => '2023-06-01',
            'status' => 'Aktif',
            'nama_bank' => 'BRI',
            'nomor_rekening' => '1000000010',
            'nama_pemilik_rekening' => 'Citra Lestari',
            'id_user' => $userKosong->id,
        ]);

        $this->actingAs($userKosong)
            ->get(route('pensiunan.histori'))
            ->assertOk()
            ->assertSee('Belum ada data persetujuan pencairan yang tersedia untuk akun Anda.');
    }

    public function test_halaman_profil_dan_akun_tanpa_tautan_pensiunan_ditangani_dengan_baik(): void
    {
        $data = $this->seedSampleData();

        $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.profil'))
            ->assertOk()
            ->assertSee('Bambang Wijaya')
            ->assertSee('Bunga Cempaka')
            ->assertSee('1000000001');

        $userTanpaProfil = User::query()->create([
            'nama' => 'Akun Baru',
            'email' => 'baru@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $this->actingAs($userTanpaProfil)
            ->get(route('dashboard.pensiunan'))
            ->assertOk()
            ->assertSee('Data Kepesertaan Belum Terhubung');
    }
}
