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

    public function test_tamu_dan_role_non_keuangan_tidak_dapat_mengakses_rute_pencairan(): void
    {
        $data = $this->seedFixtures();

        $rekap = RekapPencairan::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'periode_bulan' => '2026-12',
            'tanggal_disetujui' => '2026-12-10',
            'jumlah' => '182000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);

        $this->get(route('dashboard.keuangan'))->assertRedirect(route('login'));
        $this->get(route('keuangan.pembayaran'))->assertRedirect(route('login'));
        $this->get(route('keuangan.pembayaran.create'))->assertRedirect(route('login'));
        $this->get(route('keuangan.pembayaran.show', $rekap->id_pencairan))->assertRedirect(route('login'));
        $this->post(route('keuangan.pembayaran.store'), [])->assertRedirect(route('login'));
        $this->post(route('keuangan.pembayaran.status', $rekap->id_pencairan), [
            'status' => RekapPencairan::STATUS_DIEKSPOR,
        ])->assertRedirect(route('login'));
        $this->get(route('keuangan.rekening'))->assertRedirect(route('login'));
        $this->get(route('keuangan.laporan'))->assertRedirect(route('login'));
        $this->get(route('keuangan.rekap.export-xlsx'))->assertRedirect(route('login'));

        foreach ([$data['hrd'], $data['userA']] as $nonKeuangan) {
            $this->actingAs($nonKeuangan)
                ->get(route('dashboard.keuangan'))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.pembayaran'))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.pembayaran.create'))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.pembayaran.show', $rekap->id_pencairan))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->post(route('keuangan.pembayaran.store'), [])
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->post(route('keuangan.pembayaran.status', $rekap->id_pencairan), [
                    'status' => RekapPencairan::STATUS_DIEKSPOR,
                ])
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.rekening'))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.laporan'))
                ->assertForbidden();

            $this->actingAs($nonKeuangan)
                ->get(route('keuangan.rekap.export-xlsx'))
                ->assertForbidden();
        }
    }

    public function test_halaman_persetujuan_pencairan_menampilkan_kandidat_belum_disetujui_dan_tanpa_status_pembayaran_manual(): void
    {
        $data = $this->seedFixtures();

        RekapPencairan::query()->create([
            'nip' => $data['pensiunanB']->nip,
            'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
            'periode_bulan' => '2026-12',
            'tanggal_disetujui' => '2026-12-01',
            'jumlah' => '560000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);

        $response = $this->actingAs($data['keuangan'])
            ->get(route('keuangan.pembayaran.create'));

        $response->assertOk();
        $response->assertSee(route('keuangan.pembayaran.store'), false);
        $response->assertSee('198501011');
        $response->assertSee('Farhan Nugraha');
        $response->assertSee('1000000011');
        $response->assertDontSee('Laras Wulandari');
        $response->assertDontSee('Status Pembayaran *');
        $response->assertDontSee('Nomor Referensi Pembayaran');
    }

    public function test_halaman_persetujuan_aman_saat_tidak_ada_kandidat_perhitungan(): void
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
        $response->assertSee('Belum ada hasil perhitungan yang menunggu persetujuan');
    }

    public function test_keuangan_dapat_menyetujui_pencairan_dan_otomatis_berstatus_disetujui(): void
    {
        $data = $this->seedFixtures();

        $response = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                'periode_bulan' => '2026-12',
                'tanggal_disetujui' => '2026-12-10',
                'jumlah' => 182000000,
            ]);

        $rekap = RekapPencairan::query()->firstOrFail();

        $response->assertRedirect(route('keuangan.pembayaran.show', $rekap->id_pencairan));
        $response->assertSessionHas('status', 'Pencairan periode 2026-12 untuk NIP 198501011 berhasil disetujui.');

        $this->assertDatabaseHas('rekap_pencairan', [
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'periode_bulan' => '2026-12',
            'jumlah' => '182000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);
    }

    public function test_store_menolak_nominal_tidak_sesuai_dan_periode_tidak_valid(): void
    {
        $data = $this->seedFixtures();

        foreach ([0, -1000, 181999999, 182000001] as $nominalTidakSesuai) {
            $response = $this->actingAs($data['keuangan'])
                ->from(route('keuangan.pembayaran.create'))
                ->post(route('keuangan.pembayaran.store'), [
                    'nip' => $data['pensiunanA']->nip,
                    'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                    'periode_bulan' => '2026-12',
                    'tanggal_disetujui' => '2026-12-12',
                    'jumlah' => $nominalTidakSesuai,
                ]);

            $response->assertRedirect(route('keuangan.pembayaran.create'));
            $response->assertSessionHasErrors('jumlah');
        }

        $badPeriod = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
                'periode_bulan' => '2026-13',
                'tanggal_disetujui' => '2026-12-12',
                'jumlah' => 182000000,
            ]);

        $badPeriod->assertSessionHasErrors('periode_bulan');
        $this->assertDatabaseCount('rekap_pencairan', 0);
    }

    public function test_store_menolak_id_perhitungan_milik_nip_lain_dan_pengajuan_ganda(): void
    {
        $data = $this->seedFixtures();

        RekapPencairan::query()->create([
            'nip' => $data['pensiunanB']->nip,
            'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
            'periode_bulan' => '2026-12',
            'tanggal_disetujui' => '2026-12-10',
            'jumlah' => '560000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);

        $mismatch = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanA']->nip,
                'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
                'periode_bulan' => '2026-12',
                'tanggal_disetujui' => '2026-12-12',
                'jumlah' => 560000000,
            ]);

        $mismatch->assertSessionHasErrors('id_perhitungan');

        $duplicate = $this->actingAs($data['keuangan'])
            ->from(route('keuangan.pembayaran.create'))
            ->post(route('keuangan.pembayaran.store'), [
                'nip' => $data['pensiunanB']->nip,
                'id_perhitungan' => $data['perhitunganB']->id_perhitungan,
                'periode_bulan' => '2026-12',
                'tanggal_disetujui' => '2026-12-12',
                'jumlah' => 560000000,
            ]);

        $duplicate->assertSessionHasErrors('id_perhitungan');
        $this->assertDatabaseCount('rekap_pencairan', 1);
    }

    public function test_export_xlsx_menghasilkan_file_xlsx_valid_dan_menandai_diekspor_ke_pusat(): void
    {
        $data = $this->seedFixtures();

        $rekap = RekapPencairan::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'periode_bulan' => '2026-12',
            'tanggal_disetujui' => '2026-12-10',
            'jumlah' => '182000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);

        $response = $this->actingAs($data['keuangan'])
            ->get(route('keuangan.rekap.export-xlsx', ['periode' => '2026-12']));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringStartsWith("PK\x03\x04", $response->getContent());

        $fresh = $rekap->fresh();
        $this->assertSame(RekapPencairan::STATUS_DIEKSPOR, $fresh->status);
        $this->assertNotNull($fresh->tanggal_ekspor);
    }

    public function test_seluruh_menu_sidebar_keuangan_terhubung_ke_rute_produksi_dan_database(): void
    {
        $data = $this->seedFixtures();

        $rekap = RekapPencairan::query()->create([
            'nip' => $data['pensiunanA']->nip,
            'id_perhitungan' => $data['perhitunganA']->id_perhitungan,
            'periode_bulan' => '2026-12',
            'tanggal_disetujui' => '2026-12-10',
            'jumlah' => '182000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $data['keuangan']->id,
        ]);

        $dashboard = $this->actingAs($data['keuangan'])->get(route('dashboard.keuangan'));
        $dashboard->assertOk();
        $dashboard->assertSee(route('keuangan.perhitungan'), false);
        $dashboard->assertSee(route('keuangan.pembayaran'), false);
        $dashboard->assertSee(route('keuangan.pembayaran.create'), false);
        $dashboard->assertSee(route('keuangan.rekening'), false);
        $dashboard->assertSee(route('keuangan.laporan'), false);
        $dashboard->assertDontSee('/preview/keuangan', false);
        $dashboard->assertSee('Farhan Nugraha');

        $daftar = $this->actingAs($data['keuangan'])->get(route('keuangan.pembayaran'));
        $daftar->assertOk();
        $daftar->assertSee('Farhan Nugraha');
        $daftar->assertSee(route('keuangan.pembayaran.show', $rekap->id_pencairan), false);
        $daftar->assertSee(route('keuangan.rekap.export-xlsx'), false);
        $daftar->assertDontSee('/preview/keuangan', false);

        $detail = $this->actingAs($data['keuangan'])->get(route('keuangan.pembayaran.show', $rekap->id_pencairan));
        $detail->assertOk();
        $detail->assertSee('Farhan Nugraha');
        $detail->assertSee(route('keuangan.pembayaran.status', $rekap->id_pencairan), false);
        $detail->assertDontSee('/preview/keuangan', false);

        $rekening = $this->actingAs($data['keuangan'])->get(route('keuangan.rekening'));
        $rekening->assertOk();
        $rekening->assertSee('Farhan Nugraha');
        $rekening->assertSee('Laras Wulandari');
        $rekening->assertSee('1000000011');
        $rekening->assertDontSee('/preview/keuangan', false);

        $laporan = $this->actingAs($data['keuangan'])->get(route('keuangan.laporan'));
        $laporan->assertOk();
        $laporan->assertSee('Farhan Nugraha');
        $laporan->assertSee(route('keuangan.rekap.export-xlsx'), false);
        $laporan->assertDontSee('/preview/keuangan', false);
    }
}
