<?php

namespace Tests\Feature;

use App\Models\AturanPerhitungan;
use App\Models\GajiPensiun;
use App\Models\Pensiunan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KeuanganPerhitunganRouteTest extends TestCase
{
    use RefreshDatabase;

    private function seedUsersAndData(): array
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

        $userPensiunan = User::query()->create([
            'nama' => 'Farhan Nugraha',
            'email' => 'farhan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $pensiunan = Pensiunan::query()->create([
            'nip' => '198501011',
            'nama' => 'Farhan Nugraha',
            'golongan' => 'III/c',
            'tanggal_masuk' => '1998-04-01',
            'tanggal_pensiunan' => '2021-04-01',
            'status' => 'Aktif',
            'id_user' => $userPensiunan->id,
            'id_hrd' => $hrd->id,
        ]);

        GajiPensiun::query()->create([
            'nip' => $pensiunan->nip,
            'jabatan' => 'Asisten',
            'pokok' => '5500000.00',
            'tunjangan' => '1500000.00',
            'total' => '7000000.00',
        ]);

        AturanPerhitungan::query()->create([
            'min_bulan' => 276,
            'max_bulan' => 288,
            'bulan_up' => 9,
            'bulan_upmk' => 8,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => '2027-12-31',
        ]);

        return compact('hrd', 'keuangan', 'userPensiunan', 'pensiunan');
    }

    public function test_tamu_dan_role_non_keuangan_tidak_dapat_mengakses_rute_perhitungan(): void
    {
        $data = $this->seedUsersAndData();

        $this->get(route('keuangan.perhitungan'))->assertRedirect(route('login'));
        $this->post(route('keuangan.perhitungan.store'), [])->assertRedirect(route('login'));

        $this->actingAs($data['hrd'])
            ->get(route('keuangan.perhitungan'))
            ->assertForbidden();

        $this->actingAs($data['userPensiunan'])
            ->get(route('keuangan.perhitungan'))
            ->assertForbidden();

        $this->actingAs($data['hrd'])
            ->post(route('keuangan.perhitungan.store'), [
                'nip' => '198501011',
                'tanggal' => '2026-12-14',
            ])
            ->assertForbidden();
    }

    public function test_keuangan_dapat_membuka_dan_menyimpan_perhitungan_via_route_http(): void
    {
        $data = $this->seedUsersAndData();

        $this->actingAs($data['keuangan'])
            ->get(route('keuangan.perhitungan'))
            ->assertOk()
            ->assertSee(route('keuangan.perhitungan.store'), false);

        $response = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.perhitungan'))
            ->post(route('keuangan.perhitungan.store'), [
                'nip' => '198501011',
                'tanggal' => '2026-12-14',
            ]);

        $response->assertRedirect(route('keuangan.perhitungan'));
        $response->assertSessionHas('status', 'Perhitungan dana pensiun berhasil disimpan.');

        $this->assertDatabaseHas('perhitungan_pensiun', [
            'nip' => '198501011',
            'id_keuangan' => $data['keuangan']->id,
            'masa_kerja' => 276,
            'masa_kerja_bulat' => 23,
            'up' => '126000000.00',
            'upmk' => '56000000.00',
            'total' => '182000000.00',
        ]);
    }

    public function test_halaman_perhitungan_menampilkan_pesan_error_aturan_dan_tanggal_di_ui(): void
    {
        $data = $this->seedUsersAndData();

        $aturanError = $this->actingAs($data['keuangan'])
            ->followingRedirects()
            ->from(route('keuangan.perhitungan'))
            ->post(route('keuangan.perhitungan.store'), [
                'nip' => '198501011',
                'tanggal' => '2024-12-31',
            ]);

        $aturanError->assertOk();
        $aturanError->assertSee('di luar masa berlaku');

        $tanggalError = $this->actingAs($data['keuangan'])
            ->followingRedirects()
            ->from(route('keuangan.perhitungan'))
            ->post(route('keuangan.perhitungan.store'), [
                'nip' => '198501011',
                'tanggal' => 'tidak-valid',
            ]);

        $tanggalError->assertOk();
        $tanggalError->assertSee('Tanggal perhitungan harus berupa tanggal yang valid.');
    }
}
