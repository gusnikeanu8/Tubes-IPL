<?php

namespace Tests\Feature;

use App\Models\AturanPerhitungan;
use App\Models\GajiPensiun;
use App\Models\HistoriPembayaran;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KeuanganPembayaranTest extends TestCase
{
    use RefreshDatabase;

    private function seedFixtures(): array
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

        $userA = User::query()->create([
            'nama' => 'Farhan Nugraha',
            'email' => 'farhan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $userB = User::query()->create([
            'nama' => 'Laras Wulandari',
            'email' => 'laras@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $pensiunanA = Pensiunan::query()->create([
            'nip' => '198501011',
            'nama' => 'Farhan Nugraha',
            'golongan' => 'III/c',
            'tanggal_masuk' => '1998-04-01',
            'tanggal_pensiunan' => '2021-04-01',
            'status' => 'Aktif',
            'nama_bank' => 'BRI',
            'nomor_rekening' => '1000000011',
            'nama_pemilik_rekening' => 'Farhan Nugraha',
            'id_user' => $userA->id,
            'id_hrd' => $hrd->id,
        ]);

        $pensiunanB = Pensiunan::query()->create([
            'nip' => '198501012',
            'nama' => 'Laras Wulandari',
            'golongan' => 'IV/a',
            'tanggal_masuk' => '1990-08-01',
            'tanggal_pensiunan' => '2020-08-01',
            'status' => 'Aktif',
            'nama_bank' => 'BCA',
            'nomor_rekening' => '1000000012',
            'nama_pemilik_rekening' => 'Laras Wulandari',
            'id_user' => $userB->id,
            'id_hrd' => $hrd->id,
        ]);

        $gajiA = GajiPensiun::query()->create([
            'nip' => $pensiunanA->nip,
            'jabatan' => 'Asisten',
            'pokok' => '5500000.00',
            'tunjangan' => '1500000.00',
            'total' => '7000000.00',
        ]);

        $gajiB = GajiPensiun::query()->create([
            'nip' => $pensiunanB->nip,
            'jabatan' => 'Manajer Senior',
            'pokok' => '15000000.00',
            'tunjangan' => '5000000.00',
            'total' => '20000000.00',
        ]);

        $aturanA = AturanPerhitungan::query()->create([
            'min_bulan' => 276,
            'max_bulan' => 288,
            'bulan_up' => 9,
            'bulan_upmk' => 8,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        $aturanB = AturanPerhitungan::query()->create([
            'min_bulan' => 288,
            'max_bulan' => null,
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        $perhitunganA = PerhitunganPensiun::query()->create([
            'nip' => $pensiunanA->nip,
            'id_gaji' => $gajiA->id_gaji,
            'id_aturan' => $aturanA->id_aturan,
            'id_keuangan' => $keuangan->id,
            'tanggal' => '2026-11-29 19:09:59',
            'masa_kerja' => 276,
            'masa_kerja_bulat' => 23,
            'total_upah' => '7000000.00',
            'bulan_up' => 9,
            'bulan_upmk' => 8,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'up' => '126000000.00',
            'upmk' => '56000000.00',
            'total' => '182000000.00',
        ]);

        $perhitunganB = PerhitunganPensiun::query()->create([
            'nip' => $pensiunanB->nip,
            'id_gaji' => $gajiB->id_gaji,
            'id_aturan' => $aturanB->id_aturan,
            'id_keuangan' => $keuangan->id,
            'tanggal' => '2026-11-29 19:09:59',
            'masa_kerja' => 360,
            'masa_kerja_bulat' => 30,
            'total_upah' => '20000000.00',
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'up' => '360000000.00',
            'upmk' => '200000000.00',
            'total' => '560000000.00',
        ]);

        return compact(
            'hrd',
            'keuangan',
            'userA',
            'userB',
            'pensiunanA',
            'pensiunanB',
            'perhitunganA',
            'perhitunganB',
        );
    }

    public function test_tamu_dan_role_non_keuangan_tidak_dapat_mengakses_rute_pembayaran(): void
    {
        $data = $this->seedFixtures();

        $pembayaran = HistoriPembayaran::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'tanggal' => '2026-12-10',
            'jumlah' => '182000000.00',
            'status' => HistoriPembayaran::STATUS_DIPROSES,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-AUTH-001',
        ]);

        $this->get(route('keuangan.pembayaran.create'))->assertRedirect(route('login'));
        $this->post(route('keuangan.pembayaran.store'), [])->assertRedirect(route('login'));
        $this->post(route('keuangan.pembayaran.status', $pembayaran->id_pembayaran), [
            'status' => HistoriPembayaran::STATUS_BERHASIL,
        ])->assertRedirect(route('login'));

        foreach ([$data['hrd'], $data['userA']] as $nonKeuangan) {
            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.pembayaran.create'))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->post(route('keuangan.pembayaran.store'), [])
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->post(route('keuangan.pembayaran.status', $pembayaran->id_pembayaran), [
                    'status' => HistoriPembayaran::STATUS_BERHASIL,
                ])
                ->assertForbidden();
        }
    }

    public function test_halaman_buat_pembayaran_menampilkan_kandidat_belum_berhasil_dan_info_rekening(): void
    {
        $data = $this->seedFixtures();

        HistoriPembayaran::query()->create([
            'nip' => $data['pensiunanB']->nip,
            'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
            'tanggal' => '2026-12-01',
            'jumlah' => '560000000.00',
            'status' => HistoriPembayaran::STATUS_BERHASIL,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-DONE-001',
        ]);

        $response = $this->actingAs($data['keuangan'])
            ->get(route('keuangan.pembayaran.create'));

        $response->assertOk();
        $response->assertSee(route('keuangan.pembayaran.store'), false);
        $response->assertSee('198501011');
        $response->assertSee('Farhan Nugraha');
        $response->assertSee('1000000011');
        $response->assertDontSee('Laras Wulandari');
    }

    public function test_halaman_buat_pembayaran_aman_saat_tidak_ada_kandidat_perhitungan(): void
    {
        $keuangan = User::query()->create([
            'nama' => 'Dinda Anggraini',
            'email' => 'dinda.keuangan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'keuangan',
        ]);

        $response = $this->actingAs($keuangan)
            ->get(route('keuangan.pembayaran.create'));

        $response->assertOk();
        $response->assertSee('Belum ada hasil perhitungan yang tersedia untuk dicatat');
    }

    public function test_keuangan_dapat_menyimpan_catatan_pembayaran_untuk_semua_status_resmi(): void
    {
        $data = $this->seedFixtures();

        $responseGagal = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                'jumlah' => 182000000,
                'tanggal' => '2026-12-10',
                'no_referensi' => 'TRX-000101',
                'status' => HistoriPembayaran::STATUS_GAGAL,
            ]);

        $responseGagal->assertRedirect(route('keuangan.pembayaran.create'));
        $responseGagal->assertSessionHas('status', 'Catatan pembayaran TRX-000101 berhasil disimpan.');

        $responseDiproses = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                'jumlah' => '182000000.00',
                'tanggal' => '2026-12-11',
                'no_referensi' => 'TRX-000102',
                'status' => HistoriPembayaran::STATUS_DIPROSES,
            ]);

        $responseDiproses->assertRedirect(route('keuangan.pembayaran.create'));

        $responseBerhasil = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanB']->nip,
                'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
                'jumlah' => 560000000,
                'tanggal' => '2026-12-12',
                'no_referensi' => 'TRX-000103',
                'status' => HistoriPembayaran::STATUS_BERHASIL,
            ]);

        $responseBerhasil->assertRedirect(route('keuangan.pembayaran.create'));

        $this->assertDatabaseHas('histori_pembayaran', [
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'jumlah' => '182000000.00',
            'status' => HistoriPembayaran::STATUS_GAGAL,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-000101',
        ]);

        $this->assertDatabaseHas('histori_pembayaran', [
            'nip' => $data['pensiunanB']->nip,
            'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
            'jumlah' => '560000000.00',
            'status' => HistoriPembayaran::STATUS_BERHASIL,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-000103',
        ]);
    }

    public function test_store_menolak_nominal_tidak_sama_persis_dengan_total_perhitungan(): void
    {
        $data = $this->seedFixtures();

        foreach ([0, -1000, 181999999, 182000001] as $nominalTidakSesuai) {
            $response = $this->actingAs($data['keuangan'])
                ->from(route('keuangan.pembayaran.create'))
                ->post(route('keuangan.pembayaran.store'), [
                    'nip' => $data['pensiunanA']->nip,
                    'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                    'jumlah' => $nominalTidakSesuai,
                    'tanggal' => '2026-12-12',
                    'no_referensi' => 'TRX-BAD-'.$nominalTidakSesuai,
                    'status' => HistoriPembayaran::STATUS_BERHASIL,
                ]);

            $response->assertRedirect(route('keuangan.pembayaran.create'));
            $response->assertSessionHasErrors('jumlah');
        }

        $this->assertDatabaseCount('histori_pembayaran', 0);
    }

    public function test_store_menolak_id_perhitungan_milik_nip_lain_dan_no_referensi_duplikat(): void
    {
        $data = $this->seedFixtures();

        HistoriPembayaran::query()->create([
            'nip' => $data['pensiunanB']->nip,
            'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
            'tanggal' => '2026-12-10',
            'jumlah' => '560000000.00',
            'status' => HistoriPembayaran::STATUS_DIPROSES,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-DUP-001',
        ]);

        // id_perhitungan milik Laras tapi dikirim dengan NIP Farhan
        $mismatch = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
                'jumlah' => 560000000,
                'tanggal' => '2026-12-12',
                'no_referensi' => 'TRX-NEW-001',
                'status' => HistoriPembayaran::STATUS_BERHASIL,
            ]);

        $mismatch->assertRedirect(route('keuangan.pembayaran.create'));
        $mismatch->assertSessionHasErrors('id_perhitungan');

        // no_referensi duplikat & status tidak valid
        $dupRef = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                'jumlah' => 182000000,
                'tanggal' => '2026-12-12',
                'no_referensi' => 'TRX-DUP-001',
                'status' => 'Selesai',
            ]);

        $dupRef->assertRedirect(route('keuangan.pembayaran.create'));
        $dupRef->assertSessionHasErrors(['no_referensi', 'status']);

        $this->assertDatabaseCount('histori_pembayaran', 1);
    }

    public function test_store_mencegah_pembayaran_ganda_bila_id_perhitungan_sudah_berhasil(): void
    {
        $data = $this->seedFixtures();

        HistoriPembayaran::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'tanggal' => '2026-12-10',
            'jumlah' => '182000000.00',
            'status' => HistoriPembayaran::STATUS_BERHASIL,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-PAID-001',
        ]);

        $response = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                'jumlah' => 182000000,
                'tanggal' => '2026-12-12',
                'no_referensi' => 'TRX-PAID-002',
                'status' => HistoriPembayaran::STATUS_BERHASIL,
            ]);

        $response->assertRedirect(route('keuangan.pembayaran.create'));
        $response->assertSessionHasErrors('id_perhitungan');
        $this->assertDatabaseCount('histori_pembayaran', 1);
    }

    public function test_update_status_mensimulasikan_perubahan_status_dan_mencegah_duplikasi_berhasil(): void
    {
        $data = $this->seedFixtures();

        $pembayaran1 = HistoriPembayaran::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'tanggal' => '2026-12-10',
            'jumlah' => '182000000.00',
            'status' => HistoriPembayaran::STATUS_DIPROSES,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-SIM-001',
        ]);

        $pembayaran2 = HistoriPembayaran::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'tanggal' => '2026-12-11',
            'jumlah' => '182000000.00',
            'status' => HistoriPembayaran::STATUS_DIPROSES,
            'id_keuangan' => $data['keuangan']->id,
            'no_referensi' => 'TRX-SIM-002',
        ]);

        // Simulasi Diproses -> Gagal
        $toGagal = $this->actingAs($data['keuangan'])
            ->from('/preview/keuangan/pembayaran/'.$pembayaran1->id_pembayaran)
            ->post(route('keuangan.pembayaran.status', $pembayaran1->id_pembayaran), [
                'status' => HistoriPembayaran::STATUS_GAGAL,
            ]);

        $toGagal->assertRedirect('/preview/keuangan/pembayaran/'.$pembayaran1->id_pembayaran);
        $this->assertSame(HistoriPembayaran::STATUS_GAGAL, $pembayaran1->fresh()->status);

        // Simulasi Gagal -> Berhasil
        $toBerhasil = $this->actingAs($data['keuangan'])
            ->from('/preview/keuangan/pembayaran/'.$pembayaran1->id_pembayaran)
            ->post(route('keuangan.pembayaran.status', $pembayaran1->id_pembayaran), [
                'status' => HistoriPembayaran::STATUS_BERHASIL,
            ]);

        $toBerhasil->assertRedirect('/preview/keuangan/pembayaran/'.$pembayaran1->id_pembayaran);
        $this->assertSame(HistoriPembayaran::STATUS_BERHASIL, $pembayaran1->fresh()->status);

        // Tidak bisa mengembalikan Berhasil -> Gagal
        $revert = $this->actingAs($data['keuangan'])
            ->from('/preview/keuangan/pembayaran/'.$pembayaran1->id_pembayaran)
            ->post(route('keuangan.pembayaran.status', $pembayaran1->id_pembayaran), [
                'status' => HistoriPembayaran::STATUS_GAGAL,
            ]);

        $revert->assertSessionHasErrors('status');
        $this->assertSame(HistoriPembayaran::STATUS_BERHASIL, $pembayaran1->fresh()->status);

        // Tidak bisa menandai transaksi lain untuk id_perhitungan yang sama menjadi Berhasil
        $duplicate = $this->actingAs($data['keuangan'])
            ->from('/preview/keuangan/pembayaran/'.$pembayaran2->id_pembayaran)
            ->post(route('keuangan.pembayaran.status', $pembayaran2->id_pembayaran), [
                'status' => HistoriPembayaran::STATUS_BERHASIL,
            ]);

        $duplicate->assertSessionHasErrors('status');
        $this->assertSame(HistoriPembayaran::STATUS_DIPROSES, $pembayaran2->fresh()->status);

        // Status tidak valid ditolak
        $invalid = $this->actingAs($data['keuangan'])
            ->from('/preview/keuangan/pembayaran/'.$pembayaran2->id_pembayaran)
            ->post(route('keuangan.pembayaran.status', $pembayaran2->id_pembayaran), [
                'status' => 'Batal',
            ]);

        $invalid->assertSessionHasErrors('status');
    }
}
