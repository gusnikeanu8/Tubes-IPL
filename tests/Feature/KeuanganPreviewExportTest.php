<?php

namespace Tests\Feature;

use Tests\TestCase;

class KeuanganPreviewExportTest extends TestCase
{
    public function test_halaman_preview_persetujuan_tidak_menampilkan_status_pembayaran_dan_no_referensi(): void
    {
        $response = $this->get(route('preview.keuangan.pembayaran.create'));

        $response->assertOk();
        $response->assertSee('Setujui Daftar Pencairan');
        $response->assertSee('periode_bulan');
        $response->assertDontSee('Status Pembayaran *');
        $response->assertDontSee('Nomor Referensi Pembayaran');
    }

    public function test_preview_persetujuan_otomatis_disetujui_tanpa_input_status(): void
    {
        $response = $this->followingRedirects()
            ->from(route('preview.keuangan.pembayaran.create'))
            ->post(route('preview.keuangan.pembayaran.store'), [
                'nip' => '198501012',
                'id_perhitungan' => 12,
                'periode_bulan' => '2026-12',
                'tanggal_disetujui' => '2026-12-21',
                'jumlah' => 560000000,
            ]);

        $response->assertOk();
        $response->assertSee('alert-success', false);
        $response->assertSee('app-alert--success', false);
        $response->assertDontSee('app-alert--danger', false);
        $response->assertDontSee('login-alert', false);
    }

    public function test_preview_persetujuan_gagal_menampilkan_pemberitahuan_merah(): void
    {
        $response = $this->followingRedirects()
            ->from(route('preview.keuangan.pembayaran.create'))
            ->post(route('preview.keuangan.pembayaran.store'), [
                'nip' => '198501012',
                'id_perhitungan' => 12,
                'periode_bulan' => '2026-13',
                'tanggal_disetujui' => '2026-12-21',
                'jumlah' => 0,
            ]);

        $response->assertOk();
        $response->assertSee('alert-danger', false);
        $response->assertSee('app-alert--danger', false);
        $response->assertDontSee('app-alert--success', false);
    }

    public function test_preview_export_xlsx_mengunduh_file_xlsx_murni(): void
    {
        $response = $this->get(route('preview.keuangan.rekap.export-xlsx', ['periode' => '2026-12']));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringStartsWith("PK\x03\x04", $response->getContent());
    }

    public function test_halaman_preview_laporan_dan_pensiunan_dapat_dibuka_tanpa_error(): void
    {
        $this->get(route('preview.keuangan.dashboard'))->assertOk();
        $this->get(route('preview.keuangan.pembayaran'))->assertOk();
        $this->get(route('preview.keuangan.laporan'))
            ->assertOk()
            ->assertSee('Export Rekap Excel (.xlsx)');
        $this->get(route('preview.pensiunan.dashboard'))->assertOk();
    }
}
