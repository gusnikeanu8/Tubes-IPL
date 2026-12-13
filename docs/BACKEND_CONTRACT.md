# Kontrak Frontend–Backend: Halaman Login JM RetirePlan

Dokumen ini menjadi panduan serah-terima antara tim frontend dan backend untuk fitur **Login (Semua Peran)** aplikasi **JM RetirePlan** (*Sistem Informasi Pembayaran Pensiunan PT Jasa Marga*), berdasarkan `PRD.md`.

---

## 1. Kontrak Rute

| Method | URL | Nama Rute | Peran Rute | Catatan |
| --- | --- | --- | --- | --- |
| `GET` | `/` | — | Entry point | Saat ini pada stub mengarahkan (`redirect`) ke `route('login')`. Backend dapat mengubahnya sesuai kebutuhan autentikasi/guest. |
| `GET` | `/login` | `login` | Menampilkan halaman login | Merender view `auth.login` (`resources/views/auth/login.blade.php`). Sebaiknya dilindungi middleware `guest`. |
| `POST` | `/login` | `login.attempt` | Memproses percobaan login | Dipanggil oleh atribut `action="{{ route('login.attempt') }}"` pada form login. Sebaiknya diberi middleware `guest` dan rate limiter (`throttle`). |

---

## 2. Kontrak Field Form

Form di `resources/views/auth/login.blade.php` mengirim HTTP `POST` ke `route('login.attempt')` dengan payload berikut:

| Nama Field | Tipe Input | Atribut Penting | Nilai Lama (`old`) | Keterangan |
| --- | --- | --- | --- | --- |
| `_token` | Hidden (`@csrf`) | — | Otomatis | Token CSRF wajib Laravel. |
| `email` | `text` | `autocomplete="username"` | `old('email')` | Menampung identitas login (`Username atau Email`). Diisi ulang otomatis bila validasi/autentikasi gagal. |
| `password` | `password` (dapat di-toggle ke `text` di UI) | `autocomplete="current-password"` | Tidak pernah diisi ulang | Kata sandi pengguna. Frontend tidak pernah mengisi ulang nilai password setelah gagal submit. |

---

## 3. Kontrak Error Bag Laravel

View `resources/views/auth/login.blade.php` dan komponen `<x-form-field>` / `<x-alert>` membaca error bag standar Laravel (`$errors`):

| Key Error (`$errors`) | Lokasi Tampil di UI | Perilaku & Pesan yang Diharapkan |
| --- | --- | --- |
| `email` | Di bawah input identitas (`<x-form-field name="email">`) | Pesan validasi server untuk kolom identitas (mis. wajib diisi, tipe data tidak valid). Input otomatis mendapat kelas `.is-invalid` dan `aria-invalid="true"`. |
| `password` | Di bawah input password (`<x-form-field name="password">`) | Pesan validasi server untuk kolom password (mis. wajib diisi). Input otomatis mendapat kelas `.is-invalid` dan `aria-invalid="true"`. |
| `login` | Alert merah (`<x-alert role="alert">`) tepat di atas tombol **"Masuk"** | Pesan kegagalan autentikasi umum. Isi pesan harus tepat: **`Username atau password salah`** (sesuai `PRD.md`). |

> **Catatan Validasi Sisi Klien:** Frontend menyediakan validasi UX sederhana di `resources/js/login-validation.js` (hanya memeriksa kekosongan field sebelum submit: `"Username atau Email wajib diisi"` dan `"Password wajib diisi"`). Tidak ada validasi format email di klien dan validasi sisi klien bukan pengganti validasi server.

---

## 4. Cara Mengganti Rute Stub Frontend dengan Controller Asli

Saat ini `routes/web.php` berisi blok **STUB FRONTEND** untuk keperluan pratinjau tampilan:

```php
// =========================================================================
// STUB FRONTEND: hanya untuk pratinjau halaman login (menggantikan welcome).
// Hapus seluruh blok ini dan ganti dengan controller autentikasi backend.
// =========================================================================
```

Langkah penggantian oleh tim backend:
1. Buat controller autentikasi (misalnya `App\Http\Controllers\Auth\LoginController`).
2. Hapus **seluruh** blok antara komentar `STUB FRONTEND` dan `AKHIR STUB FRONTEND` di `routes/web.php`.
3. Daftarkan kembali rute pengganti yang mengarah ke controller asli sambil **mempertahankan nama rute `login` dan `login.attempt`**, misalnya:

```php
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:login')
        ->name('login.attempt');
});
```

4. Saat login gagal (kredensial salah), kembalikan response ke rute `login` dengan `withInput($request->only('email'))` (atau `->onlyInput('email')`) dan error bag key `login`:

```php
return back()
    ->withInput($request->only('email'))
    ->withErrors([
        'login' => 'Username atau password salah',
    ]);
```

---

## 5. Daftar Tugas Backend (Sesuai `PRD.md`)

1. **Autentikasi Tiga Tabel Akun dengan Password Ter-hash**
   - Sesuai `PRD.md`, akun pengguna tersebar di tiga tabel pada database `db_pembayaran_pensiunan`:
     - `hrd` (`id_hrd`, `nama`, `email`, `password`)
     - `divisi_keuangan` (`id_keuangan`, `nama`, `email`, `password`)
     - `pensiunan` (`nip`, `id_hrd`, `nama`, `email`, `password`, `golongan`, `tanggal_pensiunan`, `status`, dll.)
   - Semua password wajib diverifikasi terhadap nilai hash (`Hash::check`), bukan teks biasa.
2. **Penentuan Peran & Tujuan Redirect**
   - Tentukan mekanisme membedakan peran (**HRD**, **Divisi Keuangan**, **Pensiunan**) dari tabel tempat akun ditemukan (misalnya multi-guard atau service autentikasi khusus + penyimpanan tipe peran di sesi).
   - Arahkan pengguna yang berhasil login ke dashboard sesuai perannya masing-masing (dashboard HRD, dashboard Divisi Keuangan, atau dashboard Pensiunan).
3. **Kebijakan Input Identitas (`email` vs `username`)**
   - Putuskan apakah form backend hanya mencocokkan kolom `email` (sesuai skema 3 tabel di `PRD.md` yang hanya memiliki kolom `email` unik tanpa kolom `username`) atau mendukung pengenal lain (mis. `nip` untuk pensiunan).
4. **Keamanan Sesi (`session()->regenerate()`)**
   - Panggil `$request->session()->regenerate()` setiap kali autentikasi berhasil untuk mencegah serangan *session fixation*, serta siapkan alur logout dengan `invalidate()` dan `regenerateToken()` pada fitur berikutnya.
5. **Validasi Server Berbahasa Indonesia**
   - Buat validasi server (FormRequest atau `$request->validate`) dengan pesan error berbahasa Indonesia pada key `email` dan `password`.
   - Untuk kegagalan pencocokan kredensial, kembalikan pesan tepat `"Username atau password salah"` pada error bag key `login`.
6. **Proteksi Brute Force (Rate Limiting / Throttle)**
   - Terapkan pembatasan percobaan login (`RateLimiter` / middleware `throttle`) pada rute `login.attempt` (`POST /login`).
7. **Penggantian Blok Rute Stub & Middleware Akses**
   - Ganti blok `STUB FRONTEND` di `routes/web.php` dengan controller asli, pasang middleware `guest` pada rute login, dan pasang middleware autentikasi/otorisasi peran pada rute dashboard masing-masing peran.

---

## 6. Butuh Keputusan Tim

### A. Fitur UI yang Belum Ada di `PRD.md`
1. **Tombol "Login dengan Google"** (`resources/views/auth/partials/alternative-actions.blade.php`)
   - Saat ini tampil non-fungsional (`type="button"`, `aria-disabled="true"`), tanpa rute maupun logika OAuth.
   - `PRD.md` belum mencantumkan OAuth Google (dan bagian *Out-of-Scope* melarang fitur tambahan tanpa persetujuan).
2. **Tautan "Daftar di sini"** (`resources/views/auth/partials/alternative-actions.blade.php`)
   - Saat ini tampil non-fungsional (`href="#"`, `aria-disabled="true"`), tanpa rute registrasi.
   - Tim perlu memutuskan apakah pendaftaran akun mandiri dibuka atau akun tetap hanya dibuat oleh HRD/admin sesuai `PRD.md`.
   - **Cara menghapus keduanya sekaligus:** hapus satu baris `@include('auth.partials.alternative-actions')` di `resources/views/auth/login.blade.php` (dan hapus file partial-nya bila tidak lagi dipakai).
3. **Label & Placeholder `"Username atau Email"`** (`resources/views/auth/login.blade.php`)
   - Nilai `"Username atau Email"` didefinisikan satu kali di variabel `$identityLabel` pada `resources/views/auth/login.blade.php` (otomatis dipakai juga oleh pesan validasi klien `"<label> wajib diisi"`).
   - Jika tim backend memutuskan login **hanya** menerima email (konsisten dengan 3 tabel `PRD.md` yang hanya memiliki kolom `email`), cukup ubah `$identityLabel = 'Email';` di satu tempat tersebut (dan opsional ubah `type="email"`/`autocomplete="email"` jika validasi format email diaktifkan).

### B. Konfigurasi Aset Frontend & Dependensi
1. **Pemuatan Bootstrap via CDN**
   - Bootstrap `5.3.3` (CSS saja, tanpa JS Bootstrap) saat ini dimuat melalui CDN jsDelivr di `resources/views/layouts/guest.blade.php` sebelum `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
2. **Sisa Konfigurasi Tailwind di Repo**
   - Direktif Tailwind (`@import 'tailwindcss'`, `@source`, `@theme`) sudah dihapus dari `resources/css/app.css` agar preflight Tailwind tidak mereset gaya Bootstrap.
   - Namun plugin `tailwindcss()` di `vite.config.js` dan dependensi `tailwindcss` / `@tailwindcss/vite` di `package.json` masih dibiarkan apa adanya. Keputusan untuk membersihkannya atau memindahkan Bootstrap ke `npm` berada di tangan tim.
3. **Belum Adanya `package-lock.json`**
   - Repositori saat ini belum memiliki file `package-lock.json`, sehingga versi dependensi NPM yang terpasang lewat `npm install` bisa berbeda antar anggota tim. Tim disarankan menyepakati apakah `package-lock.json` perlu dikomit ke repositori.

---

## 7. Cara Memasang Logo Aplikasi

Direktori `public/images/` sudah disiapkan dengan `.gitkeep`. Komponen `resources/views/components/brand-logo.blade.php` otomatis mencari file `public/images/logo.png`.

- **Langkah pemasangan:** simpan file gambar logo langsung ke `public/images/logo.png`.
- **Ketentuan aset yang disarankan:**
  - Berupa tanda/logo merek (*brand mark*) berlatar **transparan** (PNG).
  - Rasio aspek **1:1 (persegi)**, ukuran minimal **512×512 px**.
- **Perilaku:** tidak perlu mengubah kode Blade atau CSS apa pun. Selama file `public/images/logo.png` belum ada, komponen menampilkan placeholder rapi (ikon gambar + `"Logo"`). Begitu file disimpan, logo otomatis tampil di header (lingkaran 44 px Midnight Navy) dan panel kiri kartu login (wadah kaca Ocean Blue 160 px).

---

## 8. Checklist Integrasi Setelah Backend Siap

- [ ] Keputusan tim disepakati untuk **Login dengan Google**, **Daftar di sini** (pertahankan/implementasikan atau hapus baris `@include('auth.partials.alternative-actions')`), dan label identitas (`$identityLabel` di `login.blade.php`).
- [ ] File logo resmi diletakkan di `public/images/logo.png` dan tampil rapi di header serta panel kiri.
- [ ] Blok `STUB FRONTEND` di `routes/web.php` dihapus dan diganti controller autentikasi asli dengan nama rute `login` dan `login.attempt`.
- [ ] Autentikasi memverifikasi password ber-hash di ketiga tabel (`hrd`, `divisi_keuangan`, `pensiunan`) dan mengarahkan masing-masing peran ke dashboard yang benar.
- [ ] Percobaan login gagal mengembalikan `old('email')` (tanpa password) dan error bag key `login` dengan pesan tepat `"Username atau password salah"`.
- [ ] Validasi server untuk `email` dan `password` mengembalikan pesan error berbahasa Indonesia dan tampil di bawah masing-masing input.
- [ ] `session()->regenerate()` berjalan saat login berhasil dan rate limiting (`throttle`) aktif pada `POST /login`.
- [ ] `tests/Feature/LoginPageTest.php` diperbarui/disesuaikan untuk menguji endpoint controller asli (termasuk kredensial valid per peran dan redirect) lalu `php artisan test` lulus seluruhnya.

---

## 9. Kontrak Frontend–Backend: Dashboard HRD & Fitur Lengkap HRD

Modul frontend HRD memakai tema, layout ([layouts/app.blade.php](file:///d:/KULIAH/SEMESTER%205/TUBES/Tubes-IPL/resources/views/layouts/app.blade.php)), komponen sidebar ([components/app-sidebar.blade.php](file:///d:/KULIAH/SEMESTER%205/TUBES/Tubes-IPL/resources/views/components/app-sidebar.blade.php)), dan palet warna yang sama dengan modul Divisi Keuangan tanpa menyentuh file controller/route backend.

> **Catatan Simulasi Preview:** Saat ini seluruh rute aksi `POST`/`PATCH`/`DELETE` pada blok `STUB FRONTEND HRD` ([routes/frontend_preview.php](file:///d:/KULIAH/SEMESTER%205/TUBES/Tubes-IPL/routes/frontend_preview.php)) hanya memvalidasi kelengkapan input dan mengembalikan error bag atau notifikasi flash sukses tanpa mengubah data di array dummy/database. Perubahan data nyata baru terlihat di daftar setelah controller backend dihubungkan ke MySQL.

### A. Kontrak Rute (Preview Sekarang vs Rute Produksi Usulan)
1. **Rute Produksi yang Sudah Ada di `routes/web.php`:**
   - `GET /dashboard/hrd` (`dashboard.hrd`) memanggil `DashboardController::show()` yang mengirim `$roleLabel = 'HRD'` dan `$name` ke `resources/views/dashboard.blade.php`, lalu merender `hrd.dashboard`.
   - `POST /logout` (`logout`).
2. **Rute Preview Saat Ini (`STUB FRONTEND HRD` di `routes/frontend_preview.php`) & Padanan Rute Produksi Usulan Backend:**

| Rute Preview Aktif | Padanan Nama Rute Produksi Usulan | Method | Keterangan / Parameter |
| --- | --- | --- | --- |
| `preview.hrd.dashboard` (`/preview/hrd`) | `dashboard.hrd` *(sudah ada)* | `GET` | Dashboard HRD (`E11`) |
| `preview.hrd.pensiunan.index` (`/preview/hrd/pensiunan`) | `hrd.pensiunan.index` | `GET` | Query opsional `q`, `status`, `open=tambah` |
| `preview.hrd.pensiunan.store` (`/preview/hrd/pensiunan`) | `hrd.pensiunan.store` | `POST` | Simpan data baru (`tambahData`) |
| `preview.hrd.pensiunan.update` (`/preview/hrd/pensiunan/{nip}`) | `hrd.pensiunan.update` | `PATCH` | Edit data pensiunan (`ubahData`), `{nip}` |
| `preview.hrd.pensiunan.status` (`/preview/hrd/pensiunan/{nip}/status`) | `hrd.pensiunan.status` | `PATCH` | Ubah status baris `Aktif` -> `Pensiun`, `{nip}` |
| `preview.hrd.pensiunan.destroy` (`/preview/hrd/pensiunan/{nip}`) | `hrd.pensiunan.destroy` | `DELETE` | Hapus data pensiunan, `{nip}` |
| `preview.hrd.rekening.index` (`/preview/hrd/rekening`) | `hrd.rekening.index` | `GET` | Query opsional `q`, `nip` |
| `preview.hrd.rekening.update` (`/preview/hrd/rekening/{nip}`) | `hrd.rekening.update` | `PATCH` | Edit rekening pensiunan (`ubahRekening`), `{nip}` |
| `preview.hrd.verifikasi.index` (`/preview/hrd/verifikasi`) | `hrd.verifikasi.index` *(USULAN C)* | `GET` | Query opsional `status` (`Menunggu`/`Disetujui`/`Ditolak`) |
| `preview.hrd.verifikasi.decision` (`/preview/hrd/verifikasi/{id}/decision`) | `hrd.verifikasi.decision` *(USULAN C)* | `PATCH` | Field `keputusan`: `disetujui` atau `ditolak`, `{id}` |
| `preview.hrd.notifikasi.index` (`/preview/hrd/notifikasi`) | `hrd.notifikasi.index` *(USULAN C)* | `GET` | Daftar notifikasi HRD |
| `preview.hrd.notifikasi.read` (`/preview/hrd/notifikasi/{id}/read`) | `hrd.notifikasi.read` *(USULAN C)* | `PATCH` | Tandai satu notifikasi dibaca, `{id}` |
| `preview.hrd.notifikasi.read-all` (`/preview/hrd/notifikasi/read-all`) | `hrd.notifikasi.read-all` *(USULAN C)* | `PATCH` | Tandai seluruh notifikasi dibaca |

### B. Kontrak Struktur Data, Error Bag, & Flash Session
- **Item `pensiunan`:** `nip`, `nama`, `golongan`, `tanggal_pensiunan` (`YYYY-MM-DD` atau `null`), `status` (`"Aktif"` | `"Pensiun"`), `nama_bank`, `nomor_rekening`, `nama_pemilik_rekening`. *(Tidak ada kolom gaji, `NIK`, maupun `Jabatan & Unit Terakhir` di UI HRD.)*
- **Data Tambahan USULAN `(C)` (belum ada di SQL):**
  - Item `berkas`: `id`, `nip`, `nama`, `jenis_berkas`, `tanggal_diajukan`, `status` (`"Menunggu"` | `"Disetujui"` | `"Ditolak"`).
  - Item `notifikasi`: `id`, `judul`, `pesan`, `waktu`, `dibaca` (boolean).
  - Hitungan yang dikirim ke view & sidebar/lonceng: `$jumlahVerifikasiMenunggu` dan `$jumlahNotifikasiBelumDibaca` (dihitung dari data sumber, bukan ditulis manual).
- **Error Bag & Auto-Reopen Dialog:**
  - `tambahData` & `ubahData` (key: `nama`, `nip`, `golongan`, `status`, `tanggal_pensiunan`, `nama_bank`, `nomor_rekening`, `nama_pemilik_rekening`).
  - `ubahRekening` (key: `nama_bank`, `nomor_rekening`, `nama_pemilik_rekening`).
  - Saat bag berisi error validasi, dialog terkait otomatis terbuka kembali (`data-open-on-load="true"`) beserta nilai `old(...)`.
- **Flash Notifikasi (`status` / `success`):** Komponen `<x-hrd-flash-alert />` membaca `session('status') ?? session('success')` dengan teks standar E13 (`"Data pensiunan berhasil ditambahkan"`, `"Data pensiunan berhasil diperbarui"`, `"Status pensiunan berhasil diperbarui"`, `"Data pensiunan berhasil dihapus"`, `"Data rekening berhasil diperbarui"`, `"Berkas berhasil disetujui"`, `"Berkas berhasil ditolak"`).

### C. Pertanyaan Wajib untuk Backend (8 Poin)
1. **Kebijakan hapus pensiunan (`DELETE hrd.pensiunan.destroy`):** Di SQL saat ini, FK `gaji_pensiun.nip`, `perhitungan_pensiun.nip`, dan `histori_pembayaran.nip` memakai `ON DELETE RESTRICT`. Bagaimana kebijakan ketika pensiunan yang sudah dirujuk tabel tersebut dihapus — ditolak dengan pesan error, cascade, atau soft delete (`deleted_at`)?
2. **Cara akun `users` pensiunan baru dibuat:** Pada SQL (`PRD.md §5.2`), `pensiunan.id_user` bertipe `BIGINT UNSIGNED NOT NULL UNIQUE` ke `users.id`, sedangkan form Tambah Data sesuai SDD tidak memuat Email/Password. Bagaimana backend mengisi `id_user` serta membuat email & password awal pensiunan?
3. **Skema database untuk Verifikasi Berkas & Pusat Notifikasi `(C)`:** Kedua tabel/entitas tersebut belum ada di `db_pembayaran_pensiunan.sql` — apakah akan dibuat migrasi tabel baru (`verifikasi_berkas`, `notifikasi_hrd`) beserta kolom persisnya?
4. **Kewajiban & format data rekening:** Di UI (`E4`), `nama_bank`, `nomor_rekening`, dan `nama_pemilik_rekening` bersifat opsional saat Tambah/Edit Pensiunan. Apakah di server wajib diisi, hanya angka, atau ada validasi panjang digit tertentu?
5. **Pengubahan NIP:** Pada mode Edit (`E5`), `nip` dibuat `readonly` karena menjadi Primary Key yang dirujuk tabel lain. Konfirmasikan bahwa `nip` memang tidak boleh diubah melalui endpoint `PATCH`.
6. **Keabsahan nilai status `"Nonaktif"`:** SRS menyebut *"aktif, pensiun, atau status lainnya"*, SDD hanya memakai **`"Aktif"`** dan **`"Pensiun"`**, sementara data awal SQL seluruhnya **`"Aktif"`**. Apakah `"Nonaktif"` perlu didukung atau dibatasi hanya `"Aktif"` & `"Pensiun"`?
7. **Kolom `tanggal_masuk`:** Kolom `tanggal_masuk` tersedia di SQL (dan dipakai Keuangan untuk menghitung masa kerja), namun tidak ditampilkan di form/tabel HRD (`E4`). Apakah backend mengisi nilai default/null atau perlu ditambahkan input khusus HRD?
8. **Pengisian `tanggal_pensiunan`:** Di SQL, `tanggal_pensiunan` didefinisikan `DATE NOT NULL`, namun di form UI opsional (`E4`) dan tabel menampilkan `"-"` bila kosong. Apakah diisi manual, otomatis tanggal saat `Ubah Status` → `Pensiun`, atau diubah menjadi nullable di SQL?

### D. Fitur Tambahan `(C)` & Keputusan Default (`E1`–`E15`) — **Butuh Keputusan Tim**
Seluruh butir berikut **belum tercantum di SRS/SDD/SQL** atau merupakan keputusan sementara frontend, sehingga berstatus **`butuh keputusan tim`**:
- **Fitur Tambahan Bagian `(C)`:** Halaman **Verifikasi Data**, halaman **Pusat Notifikasi** + lonceng header berlencana, panel **Status Verifikasi Berkas**, panel **Antrean Verifikasi Berkas Baru**, panel **Pensiunan Baru Terdaftar**, kartu **Aksi Cepat**, dan tombol header **"Tinjau Verifikasi (N)"** & **"Tambah Pensiunan"** di Dashboard HRD.
- **Keputusan Default `E1`–`E15`:**
  - `E1`: Nilai status hanya `"Aktif"` dan `"Pensiun"` (tanpa `"Nonaktif"`).
  - `E2`: Tidak ada kolom/field `NIK` maupun `Jabatan & Unit Terakhir`.
  - `E3`: Kolom tabel Data Pensiunan (`No`, `Nama & NIP`, `Golongan`, `Tanggal Pensiun`, `Status`, `Aksi`), `"Menampilkan X dari Y data"`, tanpa pagination.
  - `E4`: Satu komponen form Tambah/Edit dengan 8 field (`Nama`, `NIP`, `Golongan`, `Status Karyawan`, `Tanggal Pensiun`, `Nama Bank`, `Nomor Rekening`, `Nama Pemilik Rekening`); tanpa `tanggal_masuk`.
  - `E5`: `NIP` read-only pada mode Edit.
  - `E6`: `Detail`, `Edit`, `Hapus`, dan `Ubah Status` memakai dialog di halaman daftar (Detail diisi dari `data-*`).
  - `E7`: HRD tidak melihat atau mengelola data gaji (`pokok`, `tunjangan`, `total`).
  - `E8`: Halaman Rekening menampilkan `Pensiunan`, `Bank` (badge), `Nomor Rekening` (monospace), `Nama Pemilik Rekening`, `Aksi` Edit rekening; tanpa status, toggle, atau hapus rekening; filter pencarian + `"Pensiunan tertentu"`; nilai kosong `"-"`.
  - `E9`: Halaman Verifikasi Data menampilkan daftar berkas (`Menunggu`/`Disetujui`/`Ditolak`), filter status, aksi `Setujui`/`Tolak` berdialog hanya untuk `Menunggu`, tanpa upload/pratinjau dokumen.
  - `E10`: Halaman Pusat Notifikasi & lonceng header dengan penanda belum dibaca, tandai satu/semua dibaca, dan isi dummy sesuai fitur HRD.
  - `E11`: Isi Dashboard HRD (3 KPI + 4 panel tambahan + 2 tombol header, tanpa grafik).
  - `E12`: 5 menu sidebar HRD (`Dashboard`, `Data Pensiunan`, `Rekening Pensiunan`, `Verifikasi Data`, `Pusat Notifikasi`) + logout `POST @csrf`.
  - `E13`: Teks pesan hasil dan kondisi kosong standar Bahasa Indonesia.
  - `E14`: Pencarian `q` (`"Cari nama atau NIP"`), filter status (`Semua Status`/`Aktif`/`Pensiun`), dan tombol `"Terapkan"`.
  - `E15`: Dataset preview konsisten (8 pensiunan dengan rekening + 1 tanggal pensiun `null`, 4 berkas verifikasi, 5 notifikasi) dengan kalkulasi dinamis terpusat.
