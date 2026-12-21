<?php

namespace Tests\Feature;

use App\Http\Controllers\KeuanganPerhitunganController;
use App\Models\AturanPerhitungan;
use App\Models\GajiPensiun;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Models\RekapPencairan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Tests\TestCase;

class KeuanganPerhitunganIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_tetap_dapat_ditampilkan_ketika_database_kosong(): void
    {
        $keuangan = User::query()->create([
            'nama' => 'Dinda Anggraini',
            'email' => 'dinda.keuangan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'keuangan',
        ]);

        $this->actingAs($keuangan);
        $this->withViewErrors([]);

        $view = app(KeuanganPerhitunganController::class)->index();

        $this->assertInstanceOf(View::class, $view);
        $this->assertSame('keuangan.perhitungan', $view->name());

        $data = $view->getData();
        $this->assertSame([], $data['aturanList']);
        $this->assertSame([], $data['kandidatPensiunan']);
        $this->assertSame([], $data['daftarPerhitungan']);
        $this->assertSame([
            'total_terhitung' => 0,
            'belum_dicatat' => 0,
            'total_belum_dicatat_fmt' => 'Rp 0',
            'jumlah_aturan' => 0,
        ], $data['ringkasan']);
        $this->assertNotEmpty($data['formAction']);

        $html = $view->render();
        $this->assertStringContainsString('Perhitungan Dana Pensiun', $html);
        $this->assertStringContainsString('0 Pensiunan', $html);
        $this->assertStringContainsString('0 Data (Rp 0)', $html);
        $this->assertStringContainsString('0 Tier Masa Kerja', $html);
    }

    public function test_index_mengirim_data_database_sesuai_kontrak_view(): void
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
            'nama' => 'Bambang Wijaya',
            'email' => 'bambang@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $userB = User::query()->create([
            'nama' => 'Farhan Nugraha',
            'email' => 'farhan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $userC = User::query()->create([
            'nama' => 'Tanpa Gaji',
            'email' => 'tanpa.gaji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $pensiunanA = Pensiunan::query()->create([
            'nip' => '198501001',
            'nama' => 'Bambang Wijaya',
            'golongan' => 'IV/a',
            'tanggal_masuk' => '1987-01-01',
            'tanggal_pensiunan' => '2020-01-01',
            'status' => 'Aktif',
            'id_user' => $userA->id,
            'id_hrd' => $hrd->id,
        ]);

        $pensiunanB = Pensiunan::query()->create([
            'nip' => '198501011',
            'nama' => 'Farhan Nugraha',
            'golongan' => 'III/c',
            'tanggal_masuk' => '1998-04-01',
            'tanggal_pensiunan' => '2021-04-01',
            'status' => 'Aktif',
            'id_user' => $userB->id,
            'id_hrd' => $hrd->id,
        ]);

        Pensiunan::query()->create([
            'nip' => '198501099',
            'nama' => 'Tanpa Gaji',
            'golongan' => 'III/a',
            'tanggal_masuk' => null,
            'tanggal_pensiunan' => '2024-01-01',
            'status' => 'Aktif',
            'id_user' => $userC->id,
            'id_hrd' => $hrd->id,
        ]);

        $gajiA = GajiPensiun::query()->create([
            'nip' => $pensiunanA->nip,
            'jabatan' => 'Kepala Grup Senior',
            'pokok' => '25000000.00',
            'tunjangan' => '10000000.00',
            'total' => '35000000.00',
        ]);

        $gajiB = GajiPensiun::query()->create([
            'nip' => $pensiunanB->nip,
            'jabatan' => 'Asisten',
            'pokok' => '5500000.00',
            'tunjangan' => '1500000.00',
            'total' => '7000000.00',
        ]);

        $aturan1 = AturanPerhitungan::query()->create([
            'min_bulan' => 276,
            'max_bulan' => 288,
            'bulan_up' => 9,
            'bulan_upmk' => 8,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => '2030-12-31',
        ]);

        $aturan2 = AturanPerhitungan::query()->create([
            'min_bulan' => 288,
            'max_bulan' => null,
            'bulan_up' => 9,
            'bulan_upmk' => 10,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => null,
        ]);

        $hitungA = PerhitunganPensiun::query()->create([
            'nip' => $pensiunanA->nip,
            'id_gaji' => $gajiA->id_gaji,
            'id_aturan' => $aturan2->id_aturan,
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

        $hitungB = PerhitunganPensiun::query()->create([
            'nip' => $pensiunanB->nip,
            'id_gaji' => $gajiB->id_gaji,
            'id_aturan' => $aturan1->id_aturan,
            'id_keuangan' => $keuangan->id,
            'tanggal' => '2026-11-30 10:00:00',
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

        RekapPencairan::query()->create([
            'nip' => $pensiunanA->nip,
            'id_perhitungan' => $hitungA->id_perhitungan,
            'periode_bulan' => '2026-11',
            'tanggal_disetujui' => '2026-11-29',
            'jumlah' => '980000000.00',
            'status' => RekapPencairan::STATUS_DISETUJUI,
            'id_keuangan' => $keuangan->id,
        ]);

        $this->actingAs($keuangan);
        $this->withViewErrors([]);

        $view = app(KeuanganPerhitunganController::class)->index();
        $data = $view->getData();

        $this->assertCount(2, $data['aturanList']);
        $this->assertSame('2025-01-01', $data['aturanList'][0]['mulai']);
        $this->assertSame('2030-12-31', $data['aturanList'][0]['sampai']);
        $this->assertNull($data['aturanList'][1]['max_bulan']);
        $this->assertNull($data['aturanList'][1]['sampai']);

        $this->assertCount(3, $data['kandidatPensiunan']);
        $this->assertSame('198501001', $data['kandidatPensiunan'][0]['nip']);
        $this->assertSame(396, $data['kandidatPensiunan'][0]['masa_kerja']);
        $this->assertSame('198501011', $data['kandidatPensiunan'][1]['nip']);
        $this->assertSame(276, $data['kandidatPensiunan'][1]['masa_kerja']);
        $this->assertSame('198501099', $data['kandidatPensiunan'][2]['nip']);
        $this->assertNull($data['kandidatPensiunan'][2]['id_gaji']);
        $this->assertSame(0, $data['kandidatPensiunan'][2]['masa_kerja']);

        $this->assertCount(2, $data['daftarPerhitungan']);
        $this->assertSame($hitungB->id_perhitungan, $data['daftarPerhitungan'][0]['id_perhitungan']);
        $this->assertSame('Belum Diajukan', $data['daftarPerhitungan'][0]['status_bayar']);
        $this->assertSame('Rp 182.000.000', $data['daftarPerhitungan'][0]['total_fmt']);
        $this->assertSame($hitungA->id_perhitungan, $data['daftarPerhitungan'][1]['id_perhitungan']);
        $this->assertSame('Sudah Disetujui', $data['daftarPerhitungan'][1]['status_bayar']);
        $this->assertSame('Rp 980.000.000', $data['daftarPerhitungan'][1]['total_fmt']);

        $this->assertSame([
            'total_terhitung' => 2,
            'belum_dicatat' => 1,
            'total_belum_dicatat_fmt' => 'Rp 182 Jt',
            'jumlah_aturan' => 2,
        ], $data['ringkasan']);

        $html = $view->render();
        $this->assertStringContainsString('Bambang Wijaya', $html);
        $this->assertStringContainsString('Farhan Nugraha', $html);
        $this->assertStringContainsString('Tanpa Gaji', $html);
        $this->assertStringContainsString('Sudah Disetujui', $html);
        $this->assertStringContainsString('Belum Diajukan', $html);
        $this->assertStringNotContainsString('Laras Wulandari', $html);
    }

    public function test_index_konsisten_dengan_database_seeder(): void
    {
        $this->seed();

        $keuangan = User::query()->where('role', 'keuangan')->firstOrFail();
        $this->actingAs($keuangan);
        $this->withViewErrors([]);

        $view = app(KeuanganPerhitunganController::class)->index();
        $data = $view->getData();

        $this->assertCount(25, $data['aturanList']);
        $this->assertCount(20, $data['kandidatPensiunan']);
        $this->assertCount(20, $data['daftarPerhitungan']);
        $this->assertSame([
            'total_terhitung' => 20,
            'belum_dicatat' => 10,
            'total_belum_dicatat_fmt' => 'Rp 4,30 M',
            'jumlah_aturan' => 25,
        ], $data['ringkasan']);

        $html = $view->render();
        $this->assertStringContainsString('20 Pensiunan', $html);
        $this->assertStringContainsString('10 Data (Rp 4,30 M)', $html);
        $this->assertStringContainsString('25 Tier Masa Kerja', $html);
    }
}
