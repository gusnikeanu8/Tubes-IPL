<?php

namespace Tests\Feature;

use App\Models\BerkasPensiunan;
use App\Models\Pensiunan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PensiunanBerkasTest extends TestCase
{
    use RefreshDatabase;

    private function seedActors(): array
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

        return compact('hrd', 'keuangan', 'userBambang', 'userSiti', 'pensiunanBambang', 'pensiunanSiti');
    }

    public function test_tamu_dan_role_lain_tidak_dapat_mengakses_rute_berkas(): void
    {
        $data = $this->seedActors();

        $this->get(route('pensiunan.berkas.index'))->assertRedirect(route('login'));
        $this->post(route('pensiunan.berkas.store'))->assertRedirect(route('login'));
        $this->get(route('pensiunan.berkas.download', 1))->assertRedirect(route('login'));
        $this->delete(route('pensiunan.berkas.destroy', 1))->assertRedirect(route('login'));

        $this->actingAs($data['hrd'])
            ->get(route('pensiunan.berkas.index'))
            ->assertForbidden();

        $this->actingAs($data['keuangan'])
            ->post(route('pensiunan.berkas.store'))
            ->assertForbidden();
    }

    public function test_pensiunan_dapat_melihat_halaman_pemberkasan_dan_checklist(): void
    {
        $data = $this->seedActors();

        $response = $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.berkas.index'));

        $response->assertOk();
        $response->assertSee('Pemberkasan Pensiunan');
        $response->assertSee('SK Pensiun');
        $response->assertSee('Buku Tabungan & Rekening');
        $response->assertSee('Kartu Keluarga');
        $response->assertSee('Surat Pengantar Pensiun');
        $response->assertSee('KTP');
        $response->assertSee('Belum ada berkas yang diunggah.');
    }

    public function test_pensiunan_dapat_mengunggah_berkas_valid_ke_storage_privat(): void
    {
        Storage::fake('local');
        $data = $this->seedActors();

        $file = UploadedFile::fake()->create('sk-pensiun-bambang.pdf', 320, 'application/pdf');

        $response = $this->actingAs($data['userBambang'])
            ->post(route('pensiunan.berkas.store'), [
                'jenis_berkas' => 'SK Pensiun',
                'file' => $file,
                'keterangan' => 'SK pensiun asli',
            ]);

        $response->assertRedirect(route('pensiunan.berkas.index'));
        $response->assertSessionHas('status', 'Berkas berhasil diunggah dan menunggu verifikasi HRD.');

        $berkas = BerkasPensiunan::query()->firstOrFail();

        $this->assertSame($data['pensiunanBambang']->nip, $berkas->nip);
        $this->assertSame('SK Pensiun', $berkas->jenis_berkas);
        $this->assertSame('sk-pensiun-bambang.pdf', $berkas->nama_file_asli);
        $this->assertSame(BerkasPensiunan::STATUS_MENUNGGU, $berkas->status);
        $this->assertSame('SK pensiun asli', $berkas->keterangan);
        $this->assertSame(now()->toDateString(), $berkas->tanggal_diajukan->toDateString());
        Storage::disk('local')->assertExists($berkas->path_file);

        $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.berkas.index'))
            ->assertOk()
            ->assertSee('sk-pensiun-bambang.pdf')
            ->assertSee('Menunggu');

        $this->actingAs($data['userBambang'])
            ->get(route('dashboard.pensiunan'))
            ->assertOk()
            ->assertSee('Pemberkasan &amp; Verifikasi HRD', false)
            ->assertSee('1/5 Jenis Terunggah');
    }

    public function test_validasi_menolak_jenis_tidak_valid_ekstensi_terlarang_dan_ukuran_berlebih(): void
    {
        Storage::fake('local');
        $data = $this->seedActors();

        $this->actingAs($data['userBambang'])
            ->post(route('pensiunan.berkas.store'), [
                'jenis_berkas' => 'Dokumen Acak',
                'file' => UploadedFile::fake()->create('script.php', 10, 'application/x-php'),
                'keterangan' => str_repeat('a', 501),
            ])
            ->assertSessionHasErrors(['jenis_berkas', 'file', 'keterangan']);

        $this->actingAs($data['userBambang'])
            ->post(route('pensiunan.berkas.store'), [
                'jenis_berkas' => 'KTP',
                'file' => UploadedFile::fake()->create('besar.pdf', 5200, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['file']);

        $this->assertSame(0, BerkasPensiunan::query()->count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_menolak_duplikasi_jenis_berkas_saat_menunggu_atau_disetujui_dan_mengizinkan_saat_ditolak(): void
    {
        Storage::fake('local');
        $data = $this->seedActors();

        BerkasPensiunan::query()->create([
            'nip' => $data['pensiunanBambang']->nip,
            'jenis_berkas' => 'SK Pensiun',
            'nama_file_asli' => 'sk-awal.pdf',
            'path_file' => 'berkas-pensiunan/198501001/sk-awal.pdf',
            'mime_type' => 'application/pdf',
            'ukuran_file' => 1024,
            'status' => BerkasPensiunan::STATUS_MENUNGGU,
            'tanggal_diajukan' => now()->toDateString(),
        ]);

        $this->actingAs($data['userBambang'])
            ->post(route('pensiunan.berkas.store'), [
                'jenis_berkas' => 'SK Pensiun',
                'file' => UploadedFile::fake()->create('sk-kedua.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('pensiunan.berkas.index'))
            ->assertSessionHasErrors('jenis_berkas');

        BerkasPensiunan::query()->where('jenis_berkas', 'SK Pensiun')->update([
            'status' => BerkasPensiunan::STATUS_DITOLAK,
            'catatan_hrd' => 'Foto buram',
        ]);

        $this->actingAs($data['userBambang'])
            ->post(route('pensiunan.berkas.store'), [
                'jenis_berkas' => 'SK Pensiun',
                'file' => UploadedFile::fake()->create('sk-revisi.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect(route('pensiunan.berkas.index'))
            ->assertSessionHas('status', 'Berkas berhasil diunggah dan menunggu verifikasi HRD.');

        $this->assertSame(2, BerkasPensiunan::query()->count());
        $this->assertSame(
            BerkasPensiunan::STATUS_MENUNGGU,
            BerkasPensiunan::query()->orderByDesc('id_berkas')->first()->status,
        );
    }

    public function test_isolasi_kepemilikan_berkas_unduh_lihat_dan_hapus(): void
    {
        Storage::fake('local');
        $data = $this->seedActors();

        $pathBambang = UploadedFile::fake()->create('kk-bambang.pdf', 200, 'application/pdf')
            ->store('berkas-pensiunan/198501001', 'local');

        $berkasBambang = BerkasPensiunan::query()->create([
            'nip' => $data['pensiunanBambang']->nip,
            'jenis_berkas' => 'Kartu Keluarga',
            'nama_file_asli' => 'kk-bambang.pdf',
            'path_file' => $pathBambang,
            'mime_type' => 'application/pdf',
            'ukuran_file' => 204800,
            'status' => BerkasPensiunan::STATUS_MENUNGGU,
            'tanggal_diajukan' => now()->toDateString(),
        ]);

        $this->actingAs($data['userSiti'])
            ->get(route('pensiunan.berkas.index'))
            ->assertOk()
            ->assertDontSee('kk-bambang.pdf');

        $this->actingAs($data['userSiti'])
            ->get(route('pensiunan.berkas.download', $berkasBambang->id_berkas))
            ->assertForbidden();

        $this->actingAs($data['userSiti'])
            ->delete(route('pensiunan.berkas.destroy', $berkasBambang->id_berkas))
            ->assertForbidden();

        $downloadResponse = $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.berkas.download', $berkasBambang->id_berkas));

        $downloadResponse->assertOk();
        $downloadResponse->assertHeader('X-Content-Type-Options', 'nosniff');

        $inlineResponse = $this->actingAs($data['userBambang'])
            ->get(route('pensiunan.berkas.download', ['id' => $berkasBambang->id_berkas, 'inline' => 1]));

        $inlineResponse->assertOk();
        $inlineResponse->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($data['userBambang'])
            ->delete(route('pensiunan.berkas.destroy', $berkasBambang->id_berkas))
            ->assertRedirect(route('pensiunan.berkas.index'))
            ->assertSessionHas('status', 'Berkas berhasil dihapus.');

        $this->assertDatabaseMissing('berkas_pensiunan', ['id_berkas' => $berkasBambang->id_berkas]);
        Storage::disk('local')->assertMissing($pathBambang);
    }

    public function test_berkas_disetujui_tidak_dapat_dihapus_oleh_pensiunan(): void
    {
        Storage::fake('local');
        $data = $this->seedActors();

        $path = UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg')
            ->store('berkas-pensiunan/198501001', 'local');

        $berkas = BerkasPensiunan::query()->create([
            'nip' => $data['pensiunanBambang']->nip,
            'jenis_berkas' => 'KTP',
            'nama_file_asli' => 'ktp.jpg',
            'path_file' => $path,
            'mime_type' => 'image/jpeg',
            'ukuran_file' => 102400,
            'status' => BerkasPensiunan::STATUS_DISETUJUI,
            'tanggal_diajukan' => now()->toDateString(),
        ]);

        $this->actingAs($data['userBambang'])
            ->delete(route('pensiunan.berkas.destroy', $berkas->id_berkas))
            ->assertRedirect(route('pensiunan.berkas.index'))
            ->assertSessionHas('error', 'Berkas yang sudah disetujui HRD tidak dapat dihapus.');

        $this->assertDatabaseHas('berkas_pensiunan', ['id_berkas' => $berkas->id_berkas]);
        Storage::disk('local')->assertExists($path);
    }

    public function test_akun_tanpa_tautan_pensiunan_ditangani_dengan_aman(): void
    {
        Storage::fake('local');

        $userTanpaProfil = User::query()->create([
            'nama' => 'Akun Baru',
            'email' => 'baru@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pensiunan',
        ]);

        $this->actingAs($userTanpaProfil)
            ->get(route('pensiunan.berkas.index'))
            ->assertOk()
            ->assertSee('Data Kepesertaan Belum Terhubung');

        $this->actingAs($userTanpaProfil)
            ->post(route('pensiunan.berkas.store'), [
                'jenis_berkas' => 'KTP',
                'file' => UploadedFile::fake()->create('ktp.png', 100, 'image/png'),
            ])
            ->assertRedirect(route('pensiunan.berkas.index'))
            ->assertSessionHas('error', 'Akun Anda belum terhubung dengan data pensiunan. Silakan hubungi bagian HRD.');

        $this->assertSame(0, BerkasPensiunan::query()->count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }
}
