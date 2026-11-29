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
