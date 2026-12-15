# To-Do List Backend Keuangan — JM RetirePlan (Basis Branch `develop` / `feat/backend-keuangan`)

Disusun berdasarkan **PRD Sistem Informasi Pembayaran Pensiunan PT Jasa Marga (Persero) Tbk** dan progres aktual repositori untuk cakupan jobdesk **Backend Keuangan**:
- Logika perhitungan pensiun
- Validasi nominal
- Simulasi pembayaran
- Histori pembayaran
- Pembuatan laporan

---

## Ringkasan Progres yang Sudah Selesai

### Fondasi & Modul Lain (dari `develop`)
- [x] **Autentikasi & Role Middleware:** `LoginController`, `DashboardController`, `EnsureUserHasRole` (alias `'role'` di `bootstrap/app.php`), dan rute auth di `routes/web.php`.
- [x] **Migration & Seeder Lengkap:** `0001_01_01_000000_create_users_table.php` (kolom `nama`, `role`), `2026_12_01_000001_create_pensiunan_module_tables.php` (5 tabel domain), dan `DatabaseSeeder.php`.
- [x] **6 Model Eloquent & Relasinya:** `User`, `Pensiunan`, `GajiPensiun`, `AturanPerhitungan`, `PerhitunganPensiun` (`public $timestamps = false`), dan `HistoriPembayaran` (`STATUS_BERHASIL`, `STATUS_GAGAL`, `STATUS_DIPROSES`, `STATUSES`).
- [x] **Modul Pensiunan (Referensi Pola):** `PensiunanDashboardController`, `PensiunanPortalService`, dan `PensiunanModuleTest`.

---

## Fase 0: Setup Kerja Lokal & Sinkronisasi Branch

- [x] Sinkronkan branch kerja `feat/backend-keuangan` dengan `origin/develop`.
- [x] Pastikan database MySQL lokal (`db_pembayaran_pensiunan`) sudah dimigrasi/di-seed (`php artisan migrate --seed` atau import `database/db_pembayaran_pensiunan.sql`) saat menjalankan aplikasi secara lokal.
- [x] Jalankan `php artisan test` untuk memastikan baseline test lulus.

---

## Fase 1: Logika Perhitungan Dana Pensiun (PRD §2.1 #3–5, §4.4, §7, §9.3–9.4)

### 1.1 Service Perhitungan (`app/Services/PerhitunganPensiunService.php`)
- [x] Ambil data `Pensiunan` beserta relasi `gaji` (`GajiPensiun`) berdasarkan `nip`; kembalikan error validasi jika `nip` tidak ada atau `gaji_pensiun` belum tersedia.
- [x] Validasi `tanggal_masuk` tidak kosong dan `tanggal_pensiunan >= tanggal_masuk`.
- [x] Hitung selisih bulan aktual (`masa_kerja`) dan pembulatan tahun (`masa_kerja_bulat`) di sisi server sesuai PRD §7.1 (sisa `0–5` bulan ke bawah, `6–11` bulan ke atas).
- [x] Konversi `masa_kerja_bulat * 12` menjadi bulan untuk pencarian aturan pada `AturanPerhitungan`.
- [x] Query `AturanPerhitungan` yang memenuhi `min_bulan <= masa_bulat_bulan`, `(max_bulan IS NULL OR masa_bulat_bulan < max_bulan)`, serta tanggal perhitungan berada dalam rentang `[mulai, sampai]`.
- [x] Tolak proses perhitungan jika aturan tidak ditemukan atau tanggal di luar masa berlaku.
- [x] Hitung ulang seluruh nominal di sisi server (`up`, `upmk`, `total`) tanpa memercayai hasil kalkulasi form browser.

### 1.2 Controller, Routing & Integrasi View `keuangan/perhitungan.blade.php`
- [x] Buat `KeuanganPerhitunganController@index` dan `store()` yang menyimpan hasil & snapshot parameter ke `perhitungan_pensiun` dengan `id_keuangan = auth()->id()`.
- [x] Daftarkan rute `keuangan.perhitungan` (`GET /keuangan/perhitungan`) dan `keuangan.perhitungan.store` (`POST /keuangan/perhitungan`) di `routes/web.php` di bawah middleware `['auth', 'role:keuangan']`.
- [x] Tampilkan pesan error validasi untuk `aturan`, `gaji`, `tanggal`, `tanggal_masuk`, dan `tanggal_pensiunan` di `resources/views/keuangan/perhitungan.blade.php`.
- [x] Perbarui tautan perhitungan di `sidebar.blade.php`, `dashboard.blade.php`, dan `buat-pembayaran.blade.php` ke rute produksi `keuangan.perhitungan` saat user terautentikasi.
- [x] Bersihkan controller duplikat/tidak terpakai (`PerhitunganPensiunController`, `AturanPerhitunganController`, `GajiPensiunController`, `HistoriPembayaranController`) dan lengkapi unit test (`PerhitunganPensiunServiceTest`) serta feature test rute HTTP (`KeuanganPerhitunganRouteTest`).

---

## Fase 2: Validasi Nominal & Simulasi Pembayaran (PRD §2.1 #6, §4.5, §8, §9.5)

### 2.1 Validasi Server & Validasi Nominal (`StorePembayaranRequest`)
- [x] Validasi `nip` wajib diisi dan ada di tabel `pensiunan` (`exists:pensiunan,nip`).
- [x] Validasi `id_perhitungan` wajib diisi, ada di tabel `perhitungan_pensiun`, dan **diverifikasi memang milik `nip` yang dipilih**.
- [x] Implementasikan **validasi nominal (`jumlah`)**: wajib diisi, numerik, `> 0`, dan cocok/tidak melebihi `perhitungan_pensiun.total` (sesuai kesepakatan tim di PRD §10).
- [x] Validasi `tanggal` wajib diisi dengan format tanggal valid (`date`).
- [x] Validasi `no_referensi` wajib diisi, maksimal 50 karakter, dan unik (`unique:histori_pembayaran,no_referensi`).
- [x] Validasi `status` wajib salah satu dari `HistoriPembayaran::STATUSES` (`Berhasil`, `Diproses`, `Gagal`).
- [x] *(Sesuai keputusan tim PRD §10)* Tambahkan validasi pencegahan pembayaran ganda bila 1 `id_perhitungan` / `nip` sudah memiliki transaksi berstatus `Berhasil`.

### 2.2 Pencatatan & Simulasi Status Pembayaran (`KeuanganPembayaranController`)
- [x] Buat method `create()` untuk mengirim `$kandidatPembayaran` (dari `PerhitunganPensiun` + relasi `Pensiunan` termasuk info rekening) dan `$formAction` ke `keuangan/buat-pembayaran.blade.php`.
- [x] Buat method `store()` untuk menyimpan catatan pembayaran ke `histori_pembayaran` dengan `id_keuangan = auth()->id()` (tanpa transfer bank nyata).
- [x] Buat method `updateStatus()` untuk menyambungkan 2 form tombol simulasi ubah status (`Berhasil` / `Gagal`) di `keuangan/pembayaran-detail.blade.php`, lengkap dengan validasi `Rule::in(HistoriPembayaran::STATUSES)` dan update ke database.

---

## Fase 3: Histori Pembayaran, Referensi Rekening & Dashboard Keuangan (PRD §2.1 #6, §4.5, §8.5)

- [ ] Sambungkan `KeuanganPembayaranController@index` ke `keuangan/pembayaran.blade.php` menggunakan query `HistoriPembayaran` + relasi (`pensiunan`, `perhitungan`, `keuangan`), beserta ringkasan hitungan status (`Berhasil`, `Diproses`, `Gagal`).
- [ ] Tambahkan filter/pencarian server-side pada histori pembayaran (berdasarkan NIP, nama pensiunan, no referensi, atau status).
- [ ] Sambungkan `KeuanganPembayaranController@show` ke `keuangan/pembayaran-detail.blade.php` untuk menampilkan detail transaksi, rincian perhitungan terkait, dan rekening tujuan (`nama_bank`, `nomor_rekening`, `nama_pemilik_rekening`).
- [ ] Buat endpoint `rekening()` untuk `keuangan/rekening.blade.php` agar menampilkan daftar `Pensiunan` + `GajiPensiun` (`pokok`, `tunjangan`, `total`) + informasi rekening dari database (read-only).
- [ ] Pisahkan/perbarui controller untuk `dashboard.keuangan` (mis. `KeuanganDashboardController@index`) agar `keuangan/dashboard.blade.php` menerima `$summary`, `$transactions`, `$donutItems`, `$trendGridLabels`, `$trendPoints`, `$budgetCards`, dan `$recentPayments` dari query database nyata.
- [ ] Hitung `$pendingBadge` (`Diproses` + `Gagal`) di `keuangan/partials/sidebar.blade.php` secara dinamis dari database (mis. lewat View Composer).

---

## Fase 4: Pembuatan Laporan Keuangan (PRD §2.2, §8.5–8.6)

- [ ] Buat `KeuanganLaporanController@index` untuk menyambungkan `keuangan/histori.blade.php` ke query `HistoriPembayaran` asli dari database.
- [ ] Hitung metrik rekapitulasi laporan dari DB: total catatan, jumlah `Berhasil`/`Diproses`/`Gagal`, dan total realisasi dana (`SUM(jumlah)` status `Berhasil`).
- [ ] Tambahkan filter laporan di sisi server berdasarkan rentang tanggal (`histori_pembayaran.tanggal`), status pembayaran, dan kata kunci pencarian.
- [ ] Pastikan fitur cetak (`window.print()`) pada `keuangan/histori.blade.php` merender hasil filter dengan rapi; tambahkan ekspor CSV/PDF jika disepakati tim.

---

## Fase 5: Rute Produksi, Pembersihan Stub Keuangan & Pengujian (PRD §6, §9.1, §9.3–9.5)

- [ ] Daftarkan seluruh rute Keuangan (`pembayaran`, `buat-pembayaran`, `detail`, `update-status`, `rekening`, `histori`, `laporan`) di `routes/web.php` dalam grup middleware `['auth', 'role:keuangan']`.
- [ ] Perbarui sisa pemanggilan `route('preview.keuangan.*')` di `resources/views/keuangan/*.blade.php` dan `resources/views/keuangan/partials/sidebar.blade.php` agar memakai rute produksi `keuangan.*` (tambahkan variabel `$statusAction` di `pembayaran-detail.blade.php`).
- [ ] Bersihkan **hanya blok stub Keuangan** (baris 6–53) di `routes/frontend_preview.php` dan hapus `resources/views/keuangan/partials/preview_data.php` *(perhatian: **jangan hapus blok STUB FRONTEND HRD** di file tersebut bila modul HRD masih memakainya, dan sesuaikan baris 243 di `tests/Feature/HrdDashboardTest.php` jika `preview.keuangan.dashboard` dihapus)*.
- [ ] Lengkapi **Feature Test** (`tests/Feature/KeuanganModuleTest.php`) untuk pembayaran, validasi nominal, `no_referensi` duplikat, simulasi ubah status, histori, rekening, laporan, dan pembatasan role.
