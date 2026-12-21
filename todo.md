# Daftar Tugas (TODO) — JM RetirePlan

Dokumen ini disusun berdasarkan [PRD.md](PRD.md) serta status implementasi aktual pada repositori.

**Legenda:**

- `[x]` Sudah dikerjakan dan tersedia di repositori
- `[ ]` Belum dikerjakan

---

# Bagian I: Modul Divisi Keuangan

## Fase 1: Fondasi Basis Data, Migrasi, Model, & Seeder

- [x] Skema database referensi tersedia di `database/db_pembayaran_pensiunan.sql` (mencakup tabel `users`, `pensiunan`, `gaji_pensiun`, `aturan_perhitungan`, `perhitungan_pensiun`, dan `histori_pembayaran`).
- [x] Migrasi Laravel tabel `users` (`0001_01_01_000000_create_users_table.php`) serta tabel `pensiunan`, `gaji_pensiun`, `aturan_perhitungan`, `perhitungan_pensiun`, dan `histori_pembayaran` (`2026_12_01_000001_create_pensiunan_module_tables.php`) tersedia di `database/migrations/`.
- [x] Model Eloquent beserta relasinya (`User`, `Pensiunan`, `GajiPensiun`, `AturanPerhitungan`, `PerhitunganPensiun`, `HistoriPembayaran`) tersedia di `app/Models/`.
- [ ] Buat Seeder untuk 25 aturan awal `aturan_perhitungan` (PRD §7.3), akun uji role `keuangan`, serta data awal `pensiunan` dan `gaji_pensiun` di `database/seeders/` agar konsisten dengan `database/db_pembayaran_pensiunan.sql`.

---

## Fase 2: Antarmuka Frontend (UI/UX & Simulasi Pratinjau Modul Keuangan)

- [x] Layout aplikasi dan navigasi sidebar khusus Divisi Keuangan (`resources/views/layouts/app.blade.php`, `resources/views/components/app-sidebar.blade.php`, `resources/views/keuangan/partials/sidebar.blade.php`, `resources/css/dashboard.css`).
- [x] Halaman **Dashboard Keuangan** (`resources/views/keuangan/dashboard.blade.php`, `resources/js/dashboard.js`) mencakup KPI ringkasan, grafik donat distribusi status, grafik tren bulanan, progres UP/UPMK/Golongan, dan tabel pembayaran terbaru.
- [x] Halaman **Perhitungan Dana Pensiun** (`resources/views/keuangan/perhitungan.blade.php`, `resources/js/perhitungan.js`) mencakup pemilihan NIP kandidat, perhitungan `masa_kerja` dan pembulatan `masa_kerja_bulat` (PRD §7.1), pencocokan rentang dan masa berlaku `aturan_perhitungan` (PRD §7.3), kalkulasi nominal UP, UPMK, serta total (PRD §7.2), dan tabel referensi aturan.
- [x] Halaman **Daftar, Pencatatan, & Detail Histori Pembayaran** (`resources/views/keuangan/pembayaran.blade.php`, `resources/views/keuangan/buat-pembayaran.blade.php`, `resources/views/keuangan/pembayaran-detail.blade.php`, `resources/js/pembayaran.js`) mencakup filter pencarian/status/tanggal, form input (`nip`, `id_perhitungan`, `tanggal`, `jumlah`, `status` `Berhasil`/`Diproses`/`Gagal`, `no_referensi`), tombol pembaruan status, dan cetak bukti.
- [x] Halaman **Data Pensiunan, Gaji & Rekening** (`resources/views/keuangan/rekening.blade.php`) mencakup daftar pensiunan, komponen gaji (`pokok`, `tunjangan`, `total`), rekening tujuan, serta pencarian dan filter bank.
- [x] Halaman **Laporan Histori Pembayaran** (`resources/views/keuangan/histori.blade.php`, `resources/js/histori.js`) mencakup ringkasan akumulasi status `Berhasil`, distribusi status, filter data, dan cetak dokumen laporan.
- [x] Rute stub pratinjau dan dummy data sementara (`routes/frontend_preview.php`, `resources/views/keuangan/partials/preview_data.php`).

---

## Fase 3: Logika Bisnis & Controller Backend (Modul Keuangan)

- [x] Middleware pembatasan akses role `keuangan` (`app/Http/Middleware/EnsureUserHasRole.php`) dan rute entry `GET /dashboard/keuangan` (`routes/web.php`, `app/Http/Controllers/DashboardController.php`).
- [ ] Implementasikan service/logika perhitungan dana pensiun di sisi server sesuai PRD §7 (ambil total gaji dari `gaji_pensiun`, hitung selisih bulan `masa_kerja`, bulatkan ke `masa_kerja_bulat` [0–5 ke bawah, 6–11 ke atas], cari aturan aktif `aturan_perhitungan` pada `[min_bulan, max_bulan)` dan `[mulai, sampai]`, serta hitung `up`, `upmk`, dan `total`).
- [ ] Implementasikan validasi penolakan perhitungan apabila data `gaji_pensiun` tidak tersedia, aturan tidak ditemukan, atau tanggal perhitungan di luar masa berlaku aturan (PRD §9.3 & §9.4).
- [ ] Hubungkan controller **Dashboard Keuangan** ke query agregasi database nyata (`perhitungan_pensiun`, `histori_pembayaran`, `pensiunan`).
- [ ] Buat controller **Perhitungan Dana Pensiun** (`index` & `store`) untuk menampilkan data dari database dan menyimpan hasil perhitungan beserta parameter dan `id_keuangan` ke tabel `perhitungan_pensiun`.
- [ ] Buat controller **Data Pensiunan, Gaji & Rekening** yang mengambil data langsung dari tabel `pensiunan` dan `gaji_pensiun`.
- [ ] Buat controller **Histori Pembayaran** (`index`, `create`, `store`, `show`, `updateStatus`) dengan validasi server (NIP terdaftar, `id_perhitungan` valid, `jumlah` valid, `status` dibatasi pada `Berhasil`/`Gagal`/`Diproses`, `no_referensi` wajib dan `unique`), serta simpan pencatat `id_keuangan` ke `histori_pembayaran`.
- [ ] Hubungkan controller **Laporan Histori Pembayaran** ke data aktual tabel `histori_pembayaran`.

---

## Fase 4: Integrasi Frontend–Backend & Penanganan Edge Cases

- [ ] Daftarkan seluruh rute produksi Modul Keuangan di `routes/web.php` di bawah middleware `auth` dan `role:keuangan`.
- [ ] Perbarui tautan sidebar (`resources/views/keuangan/partials/sidebar.blade.php`) dan seluruh `route('preview.keuangan.*')` / `formAction` pada `resources/views/keuangan/*.blade.php` agar mengarah ke rute controller produksi.
- [ ] Hapus ketergantungan ke `preview_data.php` di seluruh view `keuangan/*` serta nonaktifkan/hapus stub `routes/frontend_preview.php` untuk rute keuangan setelah integrasi selesai.
- [ ] Verifikasi tampilan error validasi server (`@error`), pesan flash session, dan kondisi data kosong (gaji belum tersedia, aturan tidak ditemukan, atau histori pembayaran belum ada) berjalan sesuai PRD.

---

## Fase 5: Pengujian (Acceptance & Feature Tests)

- [ ] Buat Unit/Feature Test skenario Data Gaji & Aturan (PRD §9.3: gaji tersedia/tidak tersedia, batas minimum & maksimum aturan, aturan tidak ditemukan, tanggal di luar masa berlaku).
- [ ] Buat Unit/Feature Test skenario Perhitungan Dana Pensiun (PRD §9.4: pembulatan 10 tahun 5 bulan → 10 tahun, 10 tahun 6 bulan → 11 tahun, 10 tahun 7 bulan → 11 tahun, perhitungan UP/UPMK/total, penyimpanan parameter ke `perhitungan_pensiun`).
- [ ] Buat Feature Test skenario Histori Pembayaran Divisi Keuangan (PRD §9.5: pencatatan valid, NIP tidak terdaftar ditolak, `no_referensi` duplikat ditolak, status `Berhasil`/`Gagal`/`Diproses`, pembaruan status).
- [ ] Buat Feature Test otorisasi role `keuangan` (memastikan pengguna role `hrd`, `pensiunan`, dan tamu tidak dapat mengakses rute Modul Keuangan).
- [ ] Jalankan seluruh pengujian (`php artisan test`) setelah integrasi dan pastikan seluruh skenario Modul Keuangan lulus.

---

## Fase 6: Konfirmasi Tim & Pengembangan Lanjutan (PRD §10 — Menunggu Keputusan)

- [ ] Konfirmasi definisi periode pembayaran untuk kebutuhan laporan periodik (saat ini belum tersedia di database).
- [ ] Konfirmasi kebijakan pencegahan pembayaran berstatus `Berhasil` ganda untuk NIP dan periode yang sama.
- [ ] Konfirmasi apakah diperlukan penyimpanan snapshot nomor/nama rekening serta alasan kegagalan pembayaran pada `histori_pembayaran`.

---

# Bagian II: Frontend Modul Pensiunan

## Fase 1: Layout, Navigasi, & Infrastruktur Akses Frontend Pensiunan

- [x] Layout aplikasi dan styling dashboard beserta aturan cetak (`@media print` dan `.no-print`) tersedia di `resources/views/layouts/app.blade.php`, `resources/views/components/app-sidebar.blade.php`, dan `resources/css/dashboard.css`.
- [x] Partial navigasi sidebar khusus Pensiunan (`resources/views/pensiunan/partials/sidebar.blade.php`) mencakup menu `Ringkasan Pensiun`, `Rincian UP & UPMK`, `Histori Pembayaran` (beserta badge jumlah transaksi), `Profil & Rekening`, dan card CTA `Bukti Pembayaran`.
- [x] Integrasi rute terproteksi `auth` + `role:pensiunan` di `routes/web.php` (`dashboard.pensiunan`, `pensiunan.perhitungan`, `pensiunan.histori`, `pensiunan.histori.show`, `pensiunan.profil`) serta koneksi controller `PensiunanDashboardController` dan `PensiunanPortalService`.

## Fase 2: Halaman Utama Frontend Modul Pensiunan

- [x] Halaman **Ringkasan Pensiun / Dashboard** (`resources/views/pensiunan/dashboard.blade.php`) menampilkan hero total hak dana pensiun + bar proporsi UP vs UPMK, stepper progres (`Data HRD` → `Hitung UP & UPMK` → `Catatan Pembayaran`), kartu rekening bank terdaftar, 3 KPI (`Masa Kerja Terhitung`, `Upah Dasar Terakhir`, `Status Pembayaran Terakhir`), ringkasan rincian UP/UPMK & profil, tabel 5 histori terbaru, serta tombol `Cetak Ringkasan`.
- [x] Halaman **Rincian Perhitungan UP & UPMK** (`resources/views/pensiunan/perhitungan.blade.php`) menampilkan dasar masa kerja aktual & pembulatan (PRD §7.1), komponen gaji (`pokok`, `tunjangan`, `total`), rumus & parameter aturan yang diterapkan (PRD §7.2–§7.3), riwayat catatan perhitungan, serta tombol `Cetak Rincian`.
- [x] Halaman **Histori Pembayaran Pensiunan** (`resources/views/pensiunan/histori.blade.php`) menampilkan 3 KPI status (`Berhasil`, `Diproses`, `Gagal`), form filter (`q`, `status`, `from`, `to`) dan reset, tabel daftar histori beserta badge status & aksi `Lihat Slip` / `Cetak Slip`, serta tombol `Cetak Histori`.
- [x] Halaman **Detail Slip Catatan Pembayaran** (`resources/views/pensiunan/histori-detail.blade.php`) menampilkan rincian transaksi (`no_referensi`, `tanggal`, `jumlah`, `status`, rekening tujuan, petugas keuangan pencatat), disclaimer non-transfer otomatis (PRD §2.2 & §8.1), referensi perhitungan terkait, dan tombol `Cetak Slip`.
- [x] Halaman **Profil Kepesertaan & Rekening** (`resources/views/pensiunan/profil.blade.php`) menampilkan detail identitas (`nip`, `nama`, `email`, `golongan`, jabatan terakhir, tanggal masuk/pensiun, estimasi masa kerja, petugas HRD pencatat) dan kartu rekening bank penerima.

## Fase 3: Interaktivitas UI, Modal Slip, & Penanganan Edge Cases

- [x] Modal pratinjau cepat slip pembayaran (`resources/views/pensiunan/partials/receipt-modal.blade.php`) dan script JS (`resources/js/histori.js`) untuk membuka/menutup modal slip (klik backdrop & tombol `Escape`), filter client-side tabel histori, dan pemicu cetak (`window.print()`).
- [x] Penanganan state kosong & kondisi batas di UI: akun belum terhubung dengan data `pensiunan` (`Data Kepesertaan Belum Terhubung`), data gaji belum tersedia, perhitungan belum dicatat (`Belum Dihitung`), serta histori pembayaran kosong (`Belum ada histori pembayaran yang tersedia untuk akun Anda`) maupun hasil filter kosong.
- [x] Tampilan bersifat read-only bagi pensiunan dan terisolasi pada data milik akun sendiri (tanpa fitur ubah histori maupun kebocoran data pensiunan lain sesuai PRD §4.2 & §8.5).
- [ ] Bersihkan atau sesuaikan rute stub `preview.pensiunan.dashboard` di `routes/frontend_preview.php` (saat ini masih memanggil `view('pensiunan.dashboard')` tanpa data controller sehingga akan error bila diakses langsung).
- [ ] Uji dan selaraskan perilaku filter ganda pada `resources/views/pensiunan/histori.blade.php` + `resources/js/histori.js` (sinkronisasi antara filter live JS dan submit form `GET`, termasuk pesan kosong saat filter serta tampilan modal slip ketika mode cetak dipicu).

## Fase 4: Verifikasi Build Aset, Responsivitas, & Pengujian Modul Pensiunan

- [x] Feature test & unit test Modul Pensiunan tersedia di `tests/Feature/PensiunanModuleTest.php` dan `tests/Unit/PensiunanPortalServiceTest.php` (mencakup redirect login, proteksi tamu & lintas role, isolasi data antar pensiunan, filter histori, empty state, dan akun tanpa tautan `pensiunan`).
- [ ] Verifikasi build aset produksi (`npm run build`) dan cek tampilan responsif (desktop/mobile) serta layout cetak (`@media print`) untuk halaman ringkasan, rincian perhitungan, histori, dan slip detail di browser.
- [ ] Jalankan seluruh test suite (`php artisan test`) untuk memastikan seluruh skenario Modul Pensiunan dan Login lulus tanpa error.

---

# Bagian III: Pembaruan Alur Opsi A — Persetujuan & Export Rekap Pencairan ke Kantor Pusat

> Pembaruan ini menerapkan alur cabang tanpa akun/login Kantor Pusat, tanpa transfer bank otomatis, serta tanpa input nomor referensi/status transfer manual (`Berhasil`/`Diproses`/`Gagal`).

## Fase A: Dokumentasi, Basis Data, & Model (`rekap_pencairan`)

- [x] Perbarui [PRD.md](PRD.md) sesuai batasan sistem tanpa Kantor Pusat, alur baru HRD → Keuangan (hitung & setujui pencairan bulanan) → Export Rekap Pencairan (Excel `.xlsx` & PDF), serta skema tabel pengganti `rekap_pencairan`.
- [x] Perbarui `database/db_pembayaran_pensiunan.sql` dan migrasi Laravel (`database/migrations/2026_12_01_000001_create_pensiunan_module_tables.php` serta migrasi upgrade `2026_12_21_000001_replace_histori_pembayaran_with_rekap_pencairan.php`) mengganti tabel `histori_pembayaran` menjadi `rekap_pencairan`.
- [x] Buat model `App\Models\RekapPencairan` serta perbarui relasi pada `Pensiunan`, `PerhitunganPensiun`, dan `User`.

## Fase B: Generator Excel `.xlsx` Murni & Preview Modul Keuangan

- [x] Buat service generator Excel `.xlsx` murni tanpa dependensi eksternal (`App\Services\XlsxExportService` menggunakan `zlib` + OOXML).
- [x] Perbarui data pratinjau (`resources/views/keuangan/partials/preview_data.php`) dan rute pratinjau (`routes/frontend_preview.php`) untuk alur persetujuan daftar pencairan bulanan serta rute download **Export Rekap Pencairan (`.xlsx`)**.
- [x] Perbarui sidebar dan seluruh tampilan frontend pratinjau Modul Keuangan (`dashboard.blade.php`, `perhitungan.blade.php`, `pembayaran.blade.php`, `buat-pembayaran.blade.php`, `pembayaran-detail.blade.php`, `histori.blade.php`, `resources/js/pembayaran.js`, `resources/js/histori.js`, `resources/css/dashboard.css`): hapus input/pilihan status `Berhasil/Diproses/Gagal` & nomor referensi bank, ganti dengan **Setujui Pencairan** (berdasarkan periode bulan) dan **Export Rekap Pencairan (Excel `.xlsx` & PDF)**.

## Fase C: Penyelarasan Modul Pensiunan & Controller Terkait

- [x] Sesuaikan `App\Services\PensiunanPortalService`, `App\Http\Controllers\PensiunanDashboardController`, `App\Http\Controllers\KeuanganPerhitunganController`, `App\Http\Controllers\KeuanganPembayaranController`, `App\Http\Requests\StorePembayaranRequest`, dan `App\Http\Controllers\HrdDashboardController` ke model `RekapPencairan`.
- [x] Perbarui seluruh tampilan Modul Pensiunan (`resources/views/pensiunan/partials/sidebar.blade.php`, `dashboard.blade.php`, `histori.blade.php`, `histori-detail.blade.php`, `partials/receipt-modal.blade.php`) agar menampilkan progres persetujuan & pengajuan rekap pencairan ke Kantor Pusat (tanpa nomor referensi/bukti transfer manual).

## Fase D: Verifikasi Build, Pint, & Pengujian

- [x] Perbarui dan tambahkan Unit/Feature Test (`PensiunanPortalServiceTest`, `PensiunanModuleTest`, `KeuanganPerhitunganIndexTest`, `KeuanganPembayaranTest`, serta `XlsxExportServiceTest` & `KeuanganPreviewExportTest`).
- [x] Jalankan `vendor/bin/pint --dirty --format agent`, `npm run build`, dan `php artisan test --compact` hingga seluruh pengujian lulus.
