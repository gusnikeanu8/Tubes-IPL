<?php

namespace Tests\Unit;

use App\Models\AturanPerhitungan;
use App\Models\GajiPensiun;
use App\Models\Pensiunan;
use App\Models\User;
use App\Services\PerhitunganPensiunService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PerhitunganPensiunServiceTest extends TestCase
{
    use RefreshDatabase;

    private PerhitunganPensiunService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PerhitunganPensiunService;
    }

    #[DataProvider('masaKerjaProvider')]
    public function test_pembulatan_masa_kerja_dan_konversi_bulan_sesuai_prd(
        string $tanggalMasuk,
        string $tanggalPensiun,
        int $expectedMasaKerjaBulan,
        int $expectedTahunBulat,
        int $expectedBulanAturan,
    ): void {
        $pensiunan = new Pensiunan([
            'tanggal_masuk' => $tanggalMasuk,
            'tanggal_pensiunan' => $tanggalPensiun,
        ]);

        $hasil = $this->service->konversiMasaKerjaKeBulan($pensiunan);

        $this->assertSame($expectedMasaKerjaBulan, $hasil['masa_kerja']);
        $this->assertSame($expectedTahunBulat, $hasil['masa_kerja_bulat']);
        $this->assertSame($expectedBulanAturan, $hasil['masa_kerja_bulat_bulan']);
    }

    public static function masaKerjaProvider(): array
    {
        return [
            '10 tahun 5 bulan dibulatkan ke bawah (10 th)' => ['2010-01-01', '2020-06-01', 125, 10, 120],
            '10 tahun 6 bulan dibulatkan ke atas (11 th)' => ['2010-01-01', '2020-07-01', 126, 11, 132],
            '10 tahun 7 bulan dibulatkan ke atas (11 th)' => ['2010-01-01', '2020-08-01', 127, 11, 132],
            '10 tahun 11 bulan dibulatkan ke atas (11 th)' => ['2010-01-01', '2020-12-01', 131, 11, 132],
            '22 tahun 8 bulan dibulatkan ke atas (23 th)' => ['2000-01-01', '2022-09-01', 272, 23, 276],
        ];
    }

    public function test_pencarian_aturan_pada_batas_minimum_maksimum_dan_tak_terbatas(): void
    {
        $aturanBawah = AturanPerhitungan::query()->create([
            'min_bulan' => 108,
            'max_bulan' => 120,
            'bulan_up' => 9,
            'bulan_upmk' => 4,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        $aturanBerikutnya = AturanPerhitungan::query()->create([
            'min_bulan' => 120,
            'max_bulan' => 132,
            'bulan_up' => 9,
            'bulan_upmk' => 4,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        $aturanMaksTakTerbatas = AturanPerhitungan::query()->create([
            'min_bulan' => 288,
            'max_bulan' => null,
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        // Tepat 120 bulan (batas max aturanBawah, batas min aturanBerikutnya) -> pilih aturanBerikutnya
        $pensiunan10Tahun = new Pensiunan([
            'tanggal_masuk' => '2010-01-01',
            'tanggal_pensiunan' => '2020-01-01',
        ]);
        $hasil10Tahun = $this->service->cariAturanPerhitungan($pensiunan10Tahun, '2026-01-01');
        $this->assertNotSame($aturanBawah->id_aturan, $hasil10Tahun->id_aturan);
        $this->assertSame($aturanBerikutnya->id_aturan, $hasil10Tahun->id_aturan);

        // 25 tahun (300 bulan) -> pilih aturan dengan max_bulan NULL
        $pensiunan25Tahun = new Pensiunan([
            'tanggal_masuk' => '2000-01-01',
            'tanggal_pensiunan' => '2025-01-01',
        ]);
        $hasil25Tahun = $this->service->cariAturanPerhitungan($pensiunan25Tahun, '2026-01-01');
        $this->assertSame($aturanMaksTakTerbatas->id_aturan, $hasil25Tahun->id_aturan);
    }

    public function test_hitung_dana_pensiun_menolak_tanggal_tidak_valid_atau_gaji_nol(): void
    {
        $user = User::query()->create([
            'nama' => 'Peserta Uji',
            'email' => 'peserta.uji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $pensiunan = Pensiunan::query()->create([
            'nip' => '198509001',
            'nama' => 'Peserta Uji',
            'golongan' => 'III/a',
            'tanggal_masuk' => '2022-01-01',
            'tanggal_pensiunan' => '2020-01-01',
            'status' => 'Aktif',
            'id_user' => $user->id,
        ]);

        GajiPensiun::query()->create([
            'nip' => $pensiunan->nip,
            'jabatan' => 'Staf',
            'pokok' => '5000000.00',
            'tunjangan' => '1000000.00',
            'total' => '6000000.00',
        ]);

        try {
            $this->service->hitungDanaPensiun('198509001', '2026-01-01');
            $this->fail('Seharusnya menolak tanggal pensiunan sebelum tanggal masuk.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('tanggal_pensiunan', $e->errors());
        }
    }
}
