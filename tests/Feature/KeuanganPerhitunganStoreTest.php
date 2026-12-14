<?php

namespace Tests\Feature;

use App\Http\Controllers\KeuanganPerhitunganController;
use App\Models\AturanPerhitungan;
use App\Models\GajiPensiun;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class KeuanganPerhitunganStoreTest extends TestCase
{
    use RefreshDatabase;

    private function seedBaseFixtures(): array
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

        $gaji = GajiPensiun::query()->create([
            'nip' => $pensiunan->nip,
            'jabatan' => 'Asisten',
            'pokok' => '5500000.00',
            'tunjangan' => '1500000.00',
            'total' => '7000000.00',
        ]);

        $aturan = AturanPerhitungan::query()->create([
            'min_bulan' => 276,
            'max_bulan' => 288,
            'bulan_up' => 9,
            'bulan_upmk' => 8,
            'faktor_up' => '2.00',
            'faktor_upmk' => '1.00',
            'mulai' => '2025-01-01',
            'sampai' => '2027-12-31',
        ]);

        return compact('hrd', 'keuangan', 'pensiunan', 'gaji', 'aturan');
    }

    public function test_store_menyimpan_hasil_perhitungan_server_dan_mengabaikan_nominal_browser(): void
    {
        $data = $this->seedBaseFixtures();
        $this->actingAs($data['keuangan']);

        $request = Request::create('/keuangan/perhitungan', 'POST', [
            'nip' => '198501011',
            'tanggal' => '2026-12-14',
            // Nilai manipulatif dari browser yang harus diabaikan oleh backend
            'id_gaji' => 999,
            'id_aturan' => 999,
            'masa_kerja' => 1,
            'masa_kerja_bulat' => 1,
            'total_upah' => 999999999,
            'bulan_up' => 99,
            'bulan_upmk' => 99,
            'faktor_up' => 99.99,
            'faktor_upmk' => 99.99,
            'up' => 999999999,
            'upmk' => 999999999,
            'total' => 999999999,
        ]);
        $request->setLaravelSession(app('session.store'));

        $response = app(KeuanganPerhitunganController::class)->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame(
            'Perhitungan dana pensiun berhasil disimpan.',
            $response->getSession()->get('status'),
        );

        $this->assertDatabaseCount('perhitungan_pensiun', 1);

        $tersimpan = PerhitunganPensiun::query()->firstOrFail();
        $this->assertSame('198501011', $tersimpan->nip);
        $this->assertSame($data['keuangan']->id, $tersimpan->id_keuangan);
        $this->assertSame($data['gaji']->id_gaji, $tersimpan->id_gaji);
        $this->assertSame($data['aturan']->id_aturan, $tersimpan->id_aturan);
        $this->assertSame('2026-12-14', $tersimpan->tanggal->format('Y-m-d'));
        $this->assertSame(276, $tersimpan->masa_kerja);
        $this->assertSame(23, $tersimpan->masa_kerja_bulat);
        $this->assertSame('7000000.00', $tersimpan->total_upah);
        $this->assertSame(9, $tersimpan->bulan_up);
        $this->assertSame(8, $tersimpan->bulan_upmk);
        $this->assertSame('2.00', $tersimpan->faktor_up);
        $this->assertSame('1.00', $tersimpan->faktor_upmk);
        $this->assertSame('126000000.00', $tersimpan->up);
        $this->assertSame('56000000.00', $tersimpan->upmk);
        $this->assertSame('182000000.00', $tersimpan->total);
    }

    public function test_store_menolak_request_jika_nip_atau_tanggal_tidak_valid(): void
    {
        $data = $this->seedBaseFixtures();
        $this->actingAs($data['keuangan']);

        $requestKosong = Request::create('/keuangan/perhitungan', 'POST', []);
        $requestKosong->setLaravelSession(app('session.store'));

        try {
            app(KeuanganPerhitunganController::class)->store($requestKosong);
            $this->fail('Seharusnya melempar ValidationException ketika nip dan tanggal kosong.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('nip', $e->errors());
            $this->assertArrayHasKey('tanggal', $e->errors());
        }

        $requestTidakValid = Request::create('/keuangan/perhitungan', 'POST', [
            'nip' => '999999999',
            'tanggal' => 'bukan-tanggal',
        ]);
        $requestTidakValid->setLaravelSession(app('session.store'));

        try {
            app(KeuanganPerhitunganController::class)->store($requestTidakValid);
            $this->fail('Seharusnya melempar ValidationException ketika nip tidak terdaftar dan tanggal tidak valid.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('nip', $e->errors());
            $this->assertArrayHasKey('tanggal', $e->errors());
        }

        $this->assertDatabaseCount('perhitungan_pensiun', 0);
    }

    public function test_store_mengembalikan_error_bag_jika_gaji_belum_tersedia(): void
    {
        $data = $this->seedBaseFixtures();
        $this->actingAs($data['keuangan']);

        $userTanpaGaji = User::query()->create([
            'nama' => 'Pensiunan Tanpa Gaji',
            'email' => 'tanpa.gaji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        Pensiunan::query()->create([
            'nip' => '198501099',
            'nama' => 'Pensiunan Tanpa Gaji',
            'golongan' => 'III/a',
            'tanggal_masuk' => '2000-01-01',
            'tanggal_pensiunan' => '2020-01-01',
            'status' => 'Aktif',
            'id_user' => $userTanpaGaji->id,
            'id_hrd' => $data['hrd']->id,
        ]);

        $request = Request::create('/keuangan/perhitungan', 'POST', [
            'nip' => '198501099',
            'tanggal' => '2026-12-14',
        ]);
        $request->setLaravelSession(app('session.store'));

        $response = app(KeuanganPerhitunganController::class)->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        /** @var ViewErrorBag $errors */
        $errors = $response->getSession()->get('errors');
        $this->assertTrue($errors->has('nip'));
        $this->assertStringContainsString(
            'Data gaji pensiun untuk pensiunan ini belum tersedia.',
            $errors->first('nip'),
        );
        $this->assertDatabaseCount('perhitungan_pensiun', 0);
    }

    public function test_store_mengembalikan_error_bag_jika_aturan_di_luar_masa_berlaku(): void
    {
        $data = $this->seedBaseFixtures();
        $this->actingAs($data['keuangan']);

        $request = Request::create('/keuangan/perhitungan', 'POST', [
            'nip' => '198501011',
            'tanggal' => '2024-12-31',
        ]);
        $request->setLaravelSession(app('session.store'));

        $response = app(KeuanganPerhitunganController::class)->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        /** @var ViewErrorBag $errors */
        $errors = $response->getSession()->get('errors');
        $this->assertTrue($errors->has('aturan'));
        $this->assertDatabaseCount('perhitungan_pensiun', 0);
    }
}
