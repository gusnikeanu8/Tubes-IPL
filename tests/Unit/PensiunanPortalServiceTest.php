<?php

namespace Tests\Unit;

use App\Models\HistoriPembayaran;
use App\Services\PensiunanPortalService;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PensiunanPortalServiceTest extends TestCase
{
    #[DataProvider('masaKerjaProvider')]
    public function test_pembulatan_masa_kerja_sesuai_aturan_prd(
        string $masuk,
        string $pensiun,
        int $expectedTahunBulat,
        int $expectedBulanAturan,
    ): void {
        $service = new PensiunanPortalService;

        $hasil = $service->hitungMasaKerja(
            CarbonImmutable::parse($masuk),
            CarbonImmutable::parse($pensiun),
        );

        $this->assertNotNull($hasil);
        $this->assertSame($expectedTahunBulat, $hasil['tahun_bulat']);
        $this->assertSame($expectedBulanAturan, $hasil['bulan_aturan']);
    }

    public static function masaKerjaProvider(): array
    {
        return [
            '10 tahun 5 bulan dibulatkan ke bawah' => ['2010-01-01', '2020-06-01', 10, 120],
            '10 tahun 6 bulan dibulatkan ke atas' => ['2010-01-01', '2020-07-01', 11, 132],
            '10 tahun 7 bulan dibulatkan ke atas' => ['2010-01-01', '2020-08-01', 11, 132],
            '10 tahun 11 bulan dibulatkan ke atas' => ['2010-01-01', '2020-12-01', 11, 132],
            '22 tahun 8 bulan dibulatkan ke atas' => ['2000-01-01', '2022-09-01', 23, 276],
        ];
    }

    public function test_ringkas_pembayaran_menghitung_total_dan_jumlah_per_status(): void
    {
        $service = new PensiunanPortalService;

        $items = collect([
            new HistoriPembayaran(['jumlah' => '500000000.00', 'status' => 'Berhasil']),
            new HistoriPembayaran(['jumlah' => '150000000.00', 'status' => 'Diproses']),
            new HistoriPembayaran(['jumlah' => '100000000.00', 'status' => 'Gagal']),
        ]);

        $ringkasan = $service->ringkasPembayaran($items);

        $this->assertSame(500000000.0, $ringkasan['total_berhasil']);
        $this->assertSame(150000000.0, $ringkasan['total_diproses']);
        $this->assertSame(100000000.0, $ringkasan['total_gagal']);
        $this->assertSame(1, $ringkasan['count_berhasil']);
        $this->assertSame(1, $ringkasan['count_diproses']);
        $this->assertSame(1, $ringkasan['count_gagal']);
        $this->assertSame(3, $ringkasan['count_total']);
    }

    public function test_format_rupiah_dan_tanggal_indonesia(): void
    {
        $this->assertSame('Rp 980.000.000', PensiunanPortalService::formatRupiah('980000000.00'));
        $this->assertSame('29 Nov 2026', PensiunanPortalService::formatTanggal(CarbonImmutable::parse('2026-11-29')));
        $this->assertSame('29 November 2026', PensiunanPortalService::formatTanggal(CarbonImmutable::parse('2026-11-29'), true));
    }
}
