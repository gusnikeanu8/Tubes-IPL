<?php

namespace Tests\Feature;

use Tests\TestCase;

class HrdDashboardTest extends TestCase
{
    public function test_halaman_dashboard_hrd_memuat_panel_e11_lencana_e12_dan_tanpa_grafik(): void
    {
        $response = $this->get(route('preview.hrd.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Selamat datang, Bunga Cempaka');
        $response->assertSee('Total Pensiunan');
        $response->assertSee('Status Aktif');
        $response->assertSee('Status Pensiun');
        $response->assertSee('Status Verifikasi Berkas');
        $response->assertSee('Antrean Verifikasi Berkas Baru');
        $response->assertSee('Pensiunan Baru Terdaftar');
        $response->assertSee('Aksi Cepat');
        $response->assertSee('Tinjau Verifikasi (2)');
        $response->assertSee('Tambah Pensiunan');
        $response->assertSee('Data Pensiunan');
        $response->assertSee('Rekening Pensiunan');
        $response->assertSee('Verifikasi Data');
        $response->assertSee('Pusat Notifikasi');
        $response->assertSee('data-hrd-bell-count', false);
        $response->assertSee('>3<', false);
        $response->assertSee('>2<', false);
        $response->assertSee('action="' . route('logout') . '"', false);
        $response->assertDontSee('data-donut-chart', false);
        $response->assertDontSee('data-trend-chart', false);
        $response->assertDontSee('Gaji Pokok');
        $response->assertDontSee('Tunjangan');
    }

    public function test_halaman_data_pensiunan_kolom_e3_filter_status_dan_pencarian(): void
    {
        $response = $this->get(route('preview.hrd.pensiunan.index'));

        $response->assertStatus(200);
        $response->assertSee('Menampilkan 8 dari 8 data');
        $response->assertSee('<th>No</th>', false);
        $response->assertSee('<th>Nama &amp; NIP</th>', false);
        $response->assertSee('<th>Golongan</th>', false);
        $response->assertSee('<th>Tanggal Pensiun</th>', false);
        $response->assertSee('<th>Status</th>', false);
        $response->assertSee('<th class="text-end">Aksi</th>', false);
        $response->assertSee('placeholder="Cari nama atau NIP"', false);
        $response->assertSee('Terapkan');
        $response->assertSee('01 Januari 2020');
        $response->assertSee('Ubah status Bambang Wijaya');
        $response->assertDontSee('Ubah status Joko Prasetyo');
        $response->assertDontSee('Nonaktif');

        $filteredStatus = $this->get(route('preview.hrd.pensiunan.index', ['status' => 'Pensiun']));
        $filteredStatus->assertStatus(200);
        $filteredStatus->assertSee('Menampilkan 3 dari 8 data');
        $filteredStatus->assertSee('Joko Prasetyo');
        $filteredStatus->assertDontSee('Bambang Wijaya');

        $byQuery = $this->get(route('preview.hrd.pensiunan.index', ['q' => '198501002']));
        $byQuery->assertStatus(200);
        $byQuery->assertSee('Menampilkan 1 dari 8 data');
        $byQuery->assertSee('Siti Rahmawati');

        $empty = $this->get(route('preview.hrd.pensiunan.index', ['q' => 'TIDAKADA999']));
        $empty->assertStatus(200);
        $empty->assertSee('Menampilkan 0 dari 8 data');
        $empty->assertSee('Data pensiunan tidak ditemukan.');
    }

    public function test_dialog_tambah_edit_detail_hapus_dan_status_beserta_field_e4(): void
    {
        $page = $this->get(route('preview.hrd.pensiunan.index'));
        $page->assertStatus(200);
        $page->assertSee('id="hrdAddDialog"', false);
        $page->assertSee('id="hrdEditDialog"', false);
        $page->assertSee('id="hrdDetailDialog"', false);
        $page->assertSee('id="hrdDeleteDialog"', false);
        $page->assertSee('id="hrdStatusDialog"', false);
        $page->assertSee('name="tanggal_pensiunan"', false);
        $page->assertSee('name="nama_bank"', false);
        $page->assertSee('name="nomor_rekening"', false);
        $page->assertSee('name="nama_pemilik_rekening"', false);
        $page->assertSee('readonly aria-readonly="true"', false);
        $page->assertDontSee('name="email"', false);
        $page->assertDontSee('name="password"', false);
        $page->assertDontSee('name="tanggal_masuk"', false);
        $page->assertDontSee('Jabatan &amp; Unit', false);

        $emptyAdd = $this->followingRedirects()
            ->from(route('preview.hrd.pensiunan.index'))
            ->post(route('preview.hrd.pensiunan.store'), []);
        $emptyAdd->assertSee('Data belum lengkap. Mohon lengkapi data.');
        $emptyAdd->assertSee('data-open-on-load="true"', false);

        $storeOk = $this->from(route('preview.hrd.pensiunan.index'))
            ->post(route('preview.hrd.pensiunan.store'), [
                'nama' => 'Tono Sutanto',
                'nip' => '198501099',
                'golongan' => 'III/c',
                'status' => 'Aktif',
            ]);
        $storeOk->assertSessionHas('status', 'Data pensiunan berhasil ditambahkan');

        $updateEmpty = $this->followingRedirects()
            ->from(route('preview.hrd.pensiunan.index'))
            ->patch(route('preview.hrd.pensiunan.update', ['nip' => '198501001']), []);
        $updateEmpty->assertSee('Data belum lengkap. Mohon lengkapi data.');

        $updateOk = $this->from(route('preview.hrd.pensiunan.index'))
            ->patch(route('preview.hrd.pensiunan.update', ['nip' => '198501001']), [
                'nama' => 'Bambang Wijaya',
                'nip' => '198501001',
                'golongan' => 'IV/a',
                'status' => 'Aktif',
                'nama_bank' => 'Bank Mandiri',
                'nomor_rekening' => '1000000001',
                'nama_pemilik_rekening' => 'Bambang Wijaya',
            ]);
        $updateOk->assertSessionHas('status', 'Data pensiunan berhasil diperbarui');

        $statusOk = $this->from(route('preview.hrd.pensiunan.index'))
            ->patch(route('preview.hrd.pensiunan.status', ['nip' => '198501001']), [
                'status' => 'Pensiun',
            ]);
        $statusOk->assertSessionHas('status', 'Status pensiunan berhasil diperbarui');

        $deleteOk = $this->from(route('preview.hrd.pensiunan.index'))
            ->delete(route('preview.hrd.pensiunan.destroy', ['nip' => '198501001']));
        $deleteOk->assertSessionHas('status', 'Data pensiunan berhasil dihapus');
    }

    public function test_halaman_rekening_pensiunan_kolom_e8_filter_dan_update(): void
    {
        $page = $this->get(route('preview.hrd.rekening.index'));

        $page->assertStatus(200);
        $page->assertSee('Rekening Pensiunan');
        $page->assertSee('<th>Pensiunan</th>', false);
        $page->assertSee('<th>Bank</th>', false);
        $page->assertSee('<th>Nomor Rekening</th>', false);
        $page->assertSee('<th>Nama Pemilik Rekening</th>', false);
        $page->assertSee('Bank Mandiri');
        $page->assertSee('1000000001');
        $page->assertSee('Pensiunan Tertentu');
        $page->assertDontSee('<th>Status</th>', false);
        $page->assertDontSee('Hapus Rekening');

        $filtered = $this->get(route('preview.hrd.rekening.index', ['nip' => '198501004']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Menampilkan 1 dari 8 data');
        $filtered->assertSee('Ratna Puspitasari');

        $emptyErr = $this->followingRedirects()
            ->from(route('preview.hrd.rekening.index'))
            ->patch(route('preview.hrd.rekening.update', ['nip' => '198501001']), []);
        $emptyErr->assertSee('Data belum lengkap. Mohon lengkapi data.');

        $updateOk = $this->from(route('preview.hrd.rekening.index'))
            ->patch(route('preview.hrd.rekening.update', ['nip' => '198501001']), [
                'nama_bank' => 'BRI',
                'nomor_rekening' => '2000000001',
                'nama_pemilik_rekening' => 'Bambang Wijaya',
            ]);
        $updateOk->assertSessionHas('status', 'Data rekening berhasil diperbarui');
    }

    public function test_halaman_verifikasi_data_dan_keputusan_e9(): void
    {
        $page = $this->get(route('preview.hrd.verifikasi.index'));

        $page->assertStatus(200);
        $page->assertSee('Verifikasi Data');
        $page->assertSee('SK Pensiun');
        $page->assertSee('Setujui');
        $page->assertSee('Tolak');
        $page->assertDontSee('Setujui Kartu Keluarga Joko Prasetyo');
        $page->assertDontSee('type="file"', false);

        $filtered = $this->get(route('preview.hrd.verifikasi.index', ['status' => 'Disetujui']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Joko Prasetyo');
        $filtered->assertDontSee('Nia Kartika');

        $approve = $this->from(route('preview.hrd.verifikasi.index'))
            ->patch(route('preview.hrd.verifikasi.decision', ['id' => 1]), ['keputusan' => 'disetujui']);
        $approve->assertSessionHas('status', 'Berkas berhasil disetujui');

        $reject = $this->from(route('preview.hrd.verifikasi.index'))
            ->patch(route('preview.hrd.verifikasi.decision', ['id' => 1]), ['keputusan' => 'ditolak']);
        $reject->assertSessionHas('status', 'Berkas berhasil ditolak');
    }

    public function test_halaman_pusat_notifikasi_dan_tandai_dibaca_e10(): void
    {
        $page = $this->get(route('preview.hrd.notifikasi.index'));

        $page->assertStatus(200);
        $page->assertSee('Pusat Notifikasi');
        $page->assertSee('Belum dibaca: 3');
        $page->assertSee('Tandai sudah dibaca');
        $page->assertSee('Tandai semua dibaca');

        $readOne = $this->from(route('preview.hrd.notifikasi.index'))
            ->patch(route('preview.hrd.notifikasi.read', ['id' => 1]));
        $readOne->assertRedirect(route('preview.hrd.notifikasi.index'));
        $readOne->assertSessionHas('status');

        $readAll = $this->from(route('preview.hrd.notifikasi.index'))
            ->patch(route('preview.hrd.notifikasi.read-all'));
        $readAll->assertRedirect(route('preview.hrd.notifikasi.index'));
        $readAll->assertSessionHas('status');
    }

    public function test_tampilan_keuangan_dan_pensiunan_serta_login_tidak_berubah(): void
    {
        $hrdView = $this->view('dashboard', [
            'roleLabel' => 'HRD',
            'name' => 'Bunga Cempaka',
        ]);
        $hrdView->assertSee('Selamat datang, Bunga Cempaka');
        $hrdView->assertSee('Status Verifikasi Berkas');

        $keuanganView = $this->view('dashboard', [
            'roleLabel' => 'Divisi Keuangan',
            'name' => 'Dinda Anggraini',
        ]);
        $keuanganView->assertSee('Selamat datang, Dinda Anggraini');
        $keuanganView->assertSee('Tercatat Berhasil');
        $keuanganView->assertSee('Perhitungan Pensiun');
        $keuanganView->assertSee('Histori Pembayaran');

        $pensiunanView = $this->view('dashboard', [
            'roleLabel' => 'Pensiunan',
            'name' => 'Bambang Wijaya',
        ]);
        $pensiunanView->assertSee('Selamat datang, Bambang Wijaya');
        $pensiunanView->assertSee('Ringkasan Pensiun');

        $this->get(route('preview.keuangan.dashboard'))->assertStatus(200)->assertSee('Tercatat Berhasil');
        $this->get(route('preview.pensiunan.dashboard'))->assertStatus(200)->assertSee('Ringkasan Pensiun');
        $this->get(route('login'))->assertStatus(200)->assertSee('Username atau Email');
    }
}
