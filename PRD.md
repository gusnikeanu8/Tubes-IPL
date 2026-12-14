# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Informasi Pembayaran Pensiunan PT Jasa Marga (Persero) Tbk

**Catatan versi:** PRD ini telah disesuaikan dengan struktur aktual database `db_pembayaran_pensiunan` pada SQL terbaru. Nama tabel, kolom, tipe data, relasi, dan batasan fitur mengikuti SQL tersebut. Fitur yang belum didukung oleh struktur database dicatat sebagai batasan atau kebutuhan pengembangan, bukan dianggap sudah tersedia.

---

## 1. Gambaran Umum dan Tujuan

### 1.1 Deskripsi Singkat

Sistem Informasi Pembayaran Pensiunan merupakan aplikasi berbasis web untuk mengelola data pensiunan, menghitung dana pensiun berdasarkan masa kerja dan aturan yang berlaku, mencatat histori pembayaran, serta menampilkan histori pembayaran kepada pensiunan.

Sistem membantu proses administrasi pembayaran pensiun agar lebih terstruktur, akurat, dapat ditelusuri, dan mudah dipantau.

### 1.2 Tujuan Sistem

- Memusatkan pengelolaan data pensiunan.
- Menyimpan informasi gaji pensiun berdasarkan NIP.
- Menghitung UP, UPMK, dan total dana pensiun berdasarkan total gaji dan aturan perhitungan.
- Menyimpan hasil perhitungan agar dapat ditinjau kembali.
- Mencatat histori pembayaran beserta tanggal, nominal, status, dan petugas keuangan.
- Menyediakan histori pembayaran yang hanya dapat diakses oleh pensiunan terkait.
- Membatasi akses sistem berdasarkan peran pengguna.

### 1.3 Target Pengguna

**1. HRD**

- Mengelola data pensiunan.
- Melihat dan mencari data pensiunan.
- Memperbarui informasi dan status pensiunan.
- Menjadi pihak yang tercatat pada data pensiunan melalui kolom `id_hrd`.

**2. Divisi Keuangan**

- Melihat data pensiunan.
- Melihat data gaji pensiun.
- Melihat hasil perhitungan dana pensiun.
- Mencatat histori pembayaran.
- Melihat histori pembayaran yang telah dicatat.

**3. Pensiunan**

- Melakukan login.
- Melihat histori pembayaran miliknya sendiri.
- Melihat tanggal, nominal, dan status pembayaran.

---

## 2. Lingkup Fitur (Scope)

### 2.1 In-Scope (Wajib Dibangun)

**1. Login dan Hak Akses**

Pengguna memasukkan email dan password. Sistem memvalidasi akun pada tabel `users` dan mengarahkan pengguna ke dashboard sesuai role.

Role yang digunakan pada SQL:

- `hrd`
- `keuangan`
- `pensiunan`

Hak akses setiap pengguna dibatasi sesuai perannya.

**2. Pengelolaan Data Pensiunan oleh HRD**

HRD dapat:

- Melihat daftar pensiunan.
- Mencari data berdasarkan nama atau NIP.
- Melihat detail data pensiunan.
- Menambahkan data pensiunan.
- Memperbarui data pensiunan.
- Memperbarui status pensiunan.
- Mengelola informasi rekening pensiunan.

Data pensiunan disimpan pada tabel `pensiunan`.

**3. Pengelolaan Data Gaji Pensiun**

Sistem menyimpan data gaji pensiun berdasarkan NIP pada tabel `gaji_pensiun`.

Data gaji disimpan pada kolom `pokok`, `tunjangan`, dan `total`. Kolom `total` digunakan sebagai dasar perhitungan dana pensiun.

**4. Pengelolaan Aturan Perhitungan**

Sistem menyimpan aturan perhitungan UP dan UPMK pada tabel `aturan_perhitungan`.

Setiap baris aturan memuat:

- Masa kerja minimum dalam bulan.
- Masa kerja maksimum dalam bulan.
- Jumlah bulan UP.
- Jumlah bulan UPMK.
- Faktor pengali UP.
- Faktor pengali UPMK.
- Tanggal mulai berlaku.
- Tanggal akhir berlaku.

**5. Perhitungan dan Penyimpanan Dana Pensiun**

Sistem menghitung dana pensiun berdasarkan masa kerja, total gaji, serta parameter UP dan UPMK dari tabel `aturan_perhitungan`. Hasil perhitungan beserta parameter yang digunakan disimpan pada tabel `perhitungan_pensiun`.

**6. Pencatatan Histori Pembayaran**

Divisi Keuangan dapat mencatat pembayaran pada tabel `histori_pembayaran`. Data yang dicatat meliputi NIP, ID hasil perhitungan, tanggal, jumlah, status, ID pengguna keuangan, dan nomor referensi pembayaran.

**7. Histori Pembayaran Pensiunan**

Pensiunan dapat melihat histori pembayaran berdasarkan NIP yang terhubung dengan akun pengguna miliknya. Pensiunan tidak diperbolehkan melihat histori pembayaran milik pensiunan lain.

### 2.2 Out-of-Scope (Tidak Dibangun pada Versi Ini)

- Pengelolaan penggajian pegawai aktif.
- Pengelolaan pajak dan pinjaman pegawai.
- Pengelolaan investasi dana pensiun.
- Integrasi transfer bank atau payment gateway otomatis.
- Pemindahan dana secara nyata melalui sistem.
- Penyimpanan alasan kegagalan pembayaran secara terpisah.
- Laporan periodik berdasarkan periode khusus yang belum tersedia pada database.

---

## 3. Tech Stack dan Constraints (Batasan Teknis)

### 3.1 Tech Stack

1. **Frontend:** Blade Template dan Bootstrap.
2. **Backend:** Laravel dan PHP.
3. **Database:** MySQL.
4. **Web Server:** Apache.

### 3.2 Batasan Teknis

- Implementasi menggunakan Laravel, PHP, Blade Template, Bootstrap, MySQL, dan Apache.
- Struktur tabel dan relasi mengikuti SQL yang digunakan dalam proyek.
- Validasi input dilakukan pada sisi server sebelum data disimpan.
- Password akun disimpan dalam bentuk hash.
- Hak akses dibatasi berdasarkan role `hrd`, `keuangan`, dan `pensiunan`.
- Pensiunan hanya dapat melihat data dan histori pembayaran miliknya sendiri.
- Sistem tidak melakukan transfer dana secara nyata.
- Perubahan struktur database harus dikoordinasikan dengan anggota tim yang menangani database.

---

## 4. Core User Flows (Alur Pengguna Utama)

### 4.1 Flow Login (Semua Peran)

1. Pengguna membuka Sistem Informasi Pembayaran Pensiunan.
2. Sistem menampilkan halaman login.
3. Pengguna memasukkan email dan password.
4. Sistem memvalidasi email dan password berdasarkan tabel `users`.
5. Jika data login valid, sistem membaca nilai `role`.
6. Sistem mengarahkan pengguna ke dashboard sesuai role.
7. Jika email atau password salah, sistem menampilkan pesan kesalahan.

### 4.2 Flow Pensiunan – Melihat Histori Pembayaran

1. Setelah login sebagai pensiunan, pengguna membuka menu Histori Pembayaran.
2. Sistem mengambil NIP berdasarkan relasi `users.id` dengan `pensiunan.id_user`.
3. Sistem mengambil histori pembayaran berdasarkan NIP tersebut.
4. Sistem menampilkan tanggal, jumlah, dan status pembayaran.
5. Jika histori belum tersedia, sistem menampilkan pesan yang sesuai.
6. Sistem membatasi hasil agar pensiunan hanya dapat melihat histori miliknya sendiri.

### 4.3 Flow HRD – Mengelola Data Pensiunan

1. Setelah login sebagai HRD, pengguna membuka menu Kelola Data Pensiunan.
2. Sistem menampilkan daftar pensiunan.
3. HRD dapat mencari data berdasarkan nama atau NIP.
4. HRD dapat menambahkan data dengan mengisi NIP, nama, golongan, tanggal masuk, tanggal pensiun, status, dan informasi rekening.
5. Akun login pensiunan dibuat pada tabel `users` dan dihubungkan melalui `id_user`.
6. Sistem mencatat akun HRD pada kolom `id_hrd`.
7. HRD dapat melihat, memperbarui informasi, dan memperbarui status pensiunan.

### 4.4 Flow Divisi Keuangan – Menghitung Dana Pensiun

1. Setelah login sebagai Divisi Keuangan, petugas membuka menu Perhitungan Dana Pensiun.
2. Sistem menampilkan daftar pensiunan.
3. Petugas memilih pensiunan berdasarkan NIP.
4. Sistem mengambil data gaji dan menghitung masa kerja.
5. Sistem mencari aturan UP dan UPMK yang sesuai.
6. Sistem menghitung UP, UPMK, dan total dana pensiun.
7. Sistem menampilkan rincian hasil perhitungan.
8. Sistem menyimpan hasil beserta parameter yang digunakan ke tabel `perhitungan_pensiun`.

### 4.5 Flow Divisi Keuangan – Mencatat Pembayaran

1. Setelah login sebagai Divisi Keuangan, petugas membuka menu Histori Pembayaran.
2. Petugas memilih NIP dan hasil perhitungan terkait.
3. Petugas memasukkan tanggal, jumlah, status, dan nomor referensi pembayaran.
4. Sistem memvalidasi data dan menyimpan pencatatan ke tabel `histori_pembayaran`.
5. Sistem menghubungkan pencatatan dengan akun petugas melalui `id_keuangan`.
6. Histori yang tersimpan dapat dilihat oleh Divisi Keuangan dan pensiunan terkait sesuai hak akses.

---

## 5. Data Model dan Database Schema

Database menggunakan MySQL dengan nama `db_pembayaran_pensiunan`. Ringkasan berikut memuat kolom utama, tipe data, dan relasi sesuai SQL terbaru.

### 5.1 Tabel `users`

Menyimpan akun seluruh pengguna sistem.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key, auto increment |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(255) | Email, unique |
| `password` | VARCHAR(255) | Password hash |
| `role` | VARCHAR(20) | `hrd`, `keuangan`, atau `pensiunan` |
| `created_at`, `updated_at` | TIMESTAMP | Waktu pembuatan dan pembaruan |

### 5.2 Tabel `pensiunan`

Menyimpan data pribadi, status, rekening, dan relasi akun pensiunan.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `nip` | VARCHAR(30) | Primary key |
| `nama` | VARCHAR(100) | Nama pensiunan |
| `golongan` | VARCHAR(30) | Golongan |
| `tanggal_masuk` | DATE | Tanggal mulai bekerja |
| `tanggal_pensiunan` | DATE | Tanggal pensiun |
| `status` | VARCHAR(30) | Status pensiunan |
| `nama_bank` | VARCHAR(100) | Nama bank |
| `nomor_rekening` | VARCHAR(30) | Nomor rekening |
| `nama_pemilik_rekening` | VARCHAR(100) | Nama pemilik rekening |
| `id_user` | BIGINT UNSIGNED | FK ke `users.id`, unique |
| `id_hrd` | BIGINT UNSIGNED | FK ke `users.id`, nullable |
| `created_at`, `updated_at` | TIMESTAMP | Waktu pembuatan dan pembaruan |

`tanggal_masuk` menjadi dasar tanggal mulai kerja. Akun pensiunan disimpan pada tabel `users` dan dihubungkan melalui `id_user`; data pensiunan tidak menyimpan email atau password secara terpisah.

### 5.3 Tabel `gaji_pensiun`

Menyimpan satu data gaji untuk setiap NIP.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_gaji` | BIGINT UNSIGNED | Primary key, auto increment |
| `nip` | VARCHAR(30) | FK ke `pensiunan.nip`, unique |
| `jabatan` | VARCHAR(100) | Jabatan terakhir, nullable |
| `pokok` | DECIMAL(15,2) | Gaji pokok, nullable |
| `tunjangan` | DECIMAL(15,2) | Tunjangan, nullable |
| `total` | DECIMAL(15,2) | Total gaji |
| `created_at`, `updated_at` | TIMESTAMP | Waktu pembuatan dan pembaruan |

Kolom `total` digunakan sebagai dasar perhitungan dan disalin ke `perhitungan_pensiun.total_upah`.

### 5.4 Tabel `aturan_perhitungan`

Menyimpan rentang masa kerja dan parameter UP/UPMK.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_aturan` | BIGINT UNSIGNED | Primary key, auto increment |
| `min_bulan` | SMALLINT UNSIGNED | Batas minimum masa kerja |
| `max_bulan` | SMALLINT UNSIGNED | Batas maksimum, nullable |
| `bulan_up`, `bulan_upmk` | TINYINT UNSIGNED | Jumlah bulan UP dan UPMK |
| `faktor_up`, `faktor_upmk` | DECIMAL(5,2) | Faktor pengali |
| `mulai`, `sampai` | DATE | Masa berlaku; `sampai` nullable |
| `created_at`, `updated_at` | TIMESTAMP | Waktu pembuatan dan pembaruan |

### 5.5 Tabel `perhitungan_pensiun`

Menyimpan hasil perhitungan dan parameter yang digunakan.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_perhitungan` | BIGINT UNSIGNED | Primary key, auto increment |
| `nip` | VARCHAR(30) | FK ke `pensiunan.nip` |
| `id_gaji` | BIGINT UNSIGNED | FK ke `gaji_pensiun.id_gaji` |
| `id_aturan` | BIGINT UNSIGNED | FK ke `aturan_perhitungan.id_aturan` |
| `id_keuangan` | BIGINT UNSIGNED | FK ke `users.id`, nullable |
| `tanggal` | DATETIME | Tanggal dan waktu perhitungan |
| `masa_kerja` | SMALLINT UNSIGNED | Masa kerja aktual dalam bulan |
| `masa_kerja_bulat` | SMALLINT UNSIGNED | Masa kerja setelah pembulatan, dalam tahun |
| `total_upah` | DECIMAL(15,2) | Total gaji yang digunakan |
| `bulan_up`, `bulan_upmk` | TINYINT UNSIGNED | Jumlah bulan UP dan UPMK |
| `faktor_up`, `faktor_upmk` | DECIMAL(5,2) | Faktor pengali UP dan UPMK |
| `up`, `upmk`, `total` | DECIMAL(16,2) | Nominal UP, UPMK, dan total dana |

### 5.6 Tabel `histori_pembayaran`

Menyimpan catatan pembayaran yang dicatat Divisi Keuangan.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_pembayaran` | BIGINT UNSIGNED | Primary key, auto increment |
| `nip` | VARCHAR(30) | FK ke `pensiunan.nip` |
| `id_perhitungan` | BIGINT UNSIGNED | FK ke `perhitungan_pensiun.id_perhitungan` |
| `tanggal` | DATE | Tanggal pembayaran |
| `jumlah` | DECIMAL(15,2) | Jumlah pembayaran |
| `status` | VARCHAR(30) | Status pembayaran |
| `id_keuangan` | BIGINT UNSIGNED | FK ke `users.id` |
| `no_referensi` | VARCHAR(50) | Nomor referensi, wajib diisi dan unique |
| `created_at`, `updated_at` | TIMESTAMP | Waktu pembuatan dan pembaruan |

Nilai status pada data SQL adalah `Berhasil`, `Gagal`, dan `Diproses`.

### 5.7 Relasi Antar Tabel

1. `users.id` → `pensiunan.id_user` (akun pensiunan).
2. `users.id` → `pensiunan.id_hrd` (HRD terkait).
3. `pensiunan.nip` → `gaji_pensiun.nip`.
4. `pensiunan.nip` → `perhitungan_pensiun.nip`.
5. `gaji_pensiun.id_gaji` → `perhitungan_pensiun.id_gaji`.
6. `aturan_perhitungan.id_aturan` → `perhitungan_pensiun.id_aturan`.
7. `users.id` → `perhitungan_pensiun.id_keuangan`.
8. `pensiunan.nip` → `histori_pembayaran.nip`.
9. `perhitungan_pensiun.id_perhitungan` → `histori_pembayaran.id_perhitungan`.
10. `users.id` → `histori_pembayaran.id_keuangan`.

### 5.8 Aturan Integritas Basis Data

- Setiap tabel memiliki primary key dan relasi menggunakan foreign key sesuai definisi SQL.
- `users.email`, `pensiunan.id_user`, `gaji_pensiun.nip`, dan `histori_pembayaran.no_referensi` memiliki UNIQUE constraint.
- Setiap data gaji, perhitungan, dan histori pembayaran harus merujuk pada data terkait yang terdaftar.
- `no_referensi` wajib diisi dan tidak boleh duplikat.
- Nominal uang menggunakan tipe data `DECIMAL`.
- Aplikasi tetap perlu memvalidasi nominal, status, NIP, serta relasi sebelum menyimpan data.

## 6. Acceptance Criteria (Kriteria Selesai)

- [ ] Pengguna dengan email dan password valid dapat login.
- [ ] Pengguna diarahkan ke dashboard sesuai role.
- [ ] Sistem menolak login dengan kredensial yang salah.
- [ ] Hak akses dibatasi berdasarkan role `hrd`, `keuangan`, dan `pensiunan`.
- [ ] HRD dapat melihat daftar pensiunan.
- [ ] HRD dapat mencari data pensiunan berdasarkan nama atau NIP.
- [ ] HRD dapat menambahkan data pensiunan sesuai kolom yang tersedia.
- [ ] HRD dapat memperbarui informasi pensiunan.
- [ ] HRD dapat memperbarui status pensiunan.
- [ ] Sistem dapat menampilkan informasi rekening pensiunan.
- [ ] Sistem dapat menghitung masa kerja dari `tanggal_masuk` dan `tanggal_pensiunan`.
- [ ] Sistem dapat mengambil komponen `pokok`, `tunjangan`, dan `total` dari tabel `gaji_pensiun`.
- [ ] Sistem dapat mengambil aturan perhitungan dari tabel `aturan_perhitungan`.
- [ ] Sistem dapat menentukan aturan berdasarkan rentang masa kerja dalam bulan.
- [ ] Sistem dapat menghitung nominal UP.
- [ ] Sistem dapat menghitung nominal UPMK.
- [ ] Sistem dapat menghitung total dana pensiun.
- [ ] Hasil perhitungan tersimpan pada tabel `perhitungan_pensiun`.
- [ ] Hasil perhitungan menyimpan nilai parameter yang digunakan.
- [ ] Divisi Keuangan dapat melihat hasil perhitungan dana pensiun.
- [ ] Divisi Keuangan dapat mencatat histori pembayaran.
- [ ] Histori pembayaran menyimpan NIP, ID perhitungan, tanggal, jumlah, status, ID pengguna keuangan, dan nomor referensi.
- [ ] Pensiunan dapat melihat histori pembayaran miliknya sendiri.
- [ ] Sistem tidak menampilkan histori pembayaran milik pensiunan lain.
- [ ] Sistem menampilkan pesan ketika histori pembayaran belum tersedia.
- [ ] Password disimpan dalam bentuk hash.
- [ ] Sistem tidak mengklaim melakukan transfer bank secara nyata.

**Catatan:** Kolom periode khusus serta pencegahan pembayaran berhasil ganda per periode belum tersedia.

## 7. Aturan Perhitungan Dana Pensiun

### 7.1 Dasar Masa Kerja

Perhitungan dana pensiun membutuhkan informasi masa kerja pensiunan.

Tabel pensiunan menyediakan kolom `tanggal_masuk` dan `tanggal_pensiunan` sebagai dasar untuk menghitung masa kerja. Tabel perhitungan_pensiun menyediakan dua kolom untuk menyimpan masa kerja:

- `masa_kerja`
- `masa_kerja_bulat`

Sistem dapat menghitung selisih kedua tanggal tersebut dalam bulan. Nilai masa kerja aktual disimpan pada masa_kerja, sedangkan hasil pembulatan tahun disimpan pada masa_kerja_bulat.

Aturan pembulatan masa kerja yang digunakan dalam kebutuhan aplikasi adalah:

- Sisa masa kerja 0 sampai 5 bulan dibulatkan ke bawah.
- Sisa masa kerja 6 sampai 11 bulan dibulatkan ke atas.
- Tepat 6 bulan termasuk pembulatan ke atas.

Contoh:

| Masa Kerja Aktual | Hasil Pembulatan |
| ----------------- | ---------------: |
| 10 tahun 5 bulan  |         10 tahun |
| 10 tahun 6 bulan  |         11 tahun |
| 10 tahun 7 bulan  |         11 tahun |
| 10 tahun 11 bulan |         11 tahun |
| 22 tahun 8 bulan  |         23 tahun |

Hasil pembulatan tahun dikonversi menjadi bulan untuk pencarian aturan pada tabel `aturan_perhitungan`.

Contoh: masa kerja 10 tahun setelah pembulatan menjadi 120 bulan.

### 7.2 Rumus Perhitungan Dana Pensiun

Perhitungan menggunakan nilai total dari tabel `gaji_pensiun`. Nilai tersebut disalin ke kolom `total_upah` pada tabel `perhitungan_pensiun` sebagai nilai gaji yang digunakan saat perhitungan.

Rumus yang digunakan:

**Nominal UP**

`up = bulan_up × total_upah × faktor_up`

**Nominal UPMK**

`upmk = bulan_upmk × total_upah × faktor_upmk`

**Total Dana Pensiun**

`total = up + upmk`

Faktor pengali berdasarkan data awal SQL:

- Faktor UP = 2.00
- Faktor UPMK = 1.00

### 7.3 Tabel Aturan Perhitungan pada SQL

Data awal tabel `aturan_perhitungan` terdiri dari 25 aturan.

| Masa Kerja Minimum (Bulan) | Masa Kerja Maksimum (Bulan) | Bulan UP | Bulan UPMK |
| -------------------------: | --------------------------: | -------: | ---------: |
|                          0 |                          12 |        1 |          0 |
|                         12 |                          24 |        2 |          0 |
|                         24 |                          36 |        3 |          0 |
|                         36 |                          48 |        4 |          2 |
|                         48 |                          60 |        5 |          2 |
|                         60 |                          72 |        6 |          2 |
|                         72 |                          84 |        7 |          3 |
|                         84 |                          96 |        8 |          3 |
|                         96 |                         108 |        9 |          3 |
|                        108 |                         120 |        9 |          4 |
|                        120 |                         132 |        9 |          4 |
|                        132 |                         144 |        9 |          4 |
|                        144 |                         156 |        9 |          5 |
|                        156 |                         168 |        9 |          5 |
|                        168 |                         180 |        9 |          5 |
|                        180 |                         192 |        9 |          6 |
|                        192 |                         204 |        9 |          6 |
|                        204 |                         216 |        9 |          6 |
|                        216 |                         228 |        9 |          7 |
|                        228 |                         240 |        9 |          7 |
|                        240 |                         252 |        9 |          7 |
|                        252 |                         264 |        9 |          8 |
|                        264 |                         276 |        9 |          8 |
|                        276 |                         288 |        9 |          8 |
|                        288 |              Tidak terbatas |        9 |         10 |

Ketentuan pencarian aturan:

1. Sistem mengambil masa kerja yang telah dibulatkan.
2. Masa kerja tahun dikonversi menjadi bulan.
3. Sistem mencari aturan dengan `min_bulan` kurang dari atau sama dengan masa kerja.
4. Sistem memastikan masa kerja lebih kecil dari `max_bulan`.
5. Jika `max_bulan` bernilai NULL, aturan tidak memiliki batas maksimum.
6. Sistem memastikan tanggal perhitungan berada pada masa berlaku aturan.
7. Sistem menggunakan satu baris aturan yang sesuai untuk memperoleh nilai UP dan UPMK.

Seluruh data awal aturan memiliki:

- `mulai`: 2025-01-01
- `sampai`: NULL

### 7.4 Penyimpanan Hasil Perhitungan

Hasil perhitungan disimpan pada tabel `perhitungan_pensiun` bersama referensi data gaji dan aturan yang digunakan. Parameter perhitungan, masa kerja, nilai UP, UPMK, dan total dana juga disimpan agar hasilnya dapat ditinjau kembali sesuai data pada saat perhitungan dilakukan.

---

## 8. Histori Pembayaran

### 8.1 Ketentuan Umum

Pencatatan pembayaran dilakukan melalui tabel `histori_pembayaran`.

Sistem mencatat histori pembayaran yang dilakukan oleh Divisi Keuangan. Sistem tidak terhubung dengan layanan perbankan dan tidak melakukan transfer dana secara nyata.

### 8.2 Data Histori Pembayaran

Data pembayaran yang dicatat meliputi NIP, hasil perhitungan terkait, tanggal, jumlah, status, petugas keuangan, dan nomor referensi. Rincian kolom serta tipe datanya tercantum pada bagian 5.6.

### 8.3 Status Pembayaran

Nilai status yang digunakan pada data SQL adalah:

- `Berhasil`
- `Gagal`
- `Diproses`

Aplikasi harus membatasi input status agar konsisten dengan nilai yang digunakan tersebut.

### 8.4 Validasi Pencatatan Pembayaran

Sebelum menyimpan histori pembayaran, sistem harus memastikan NIP dan hasil perhitungan terkait tersedia, jumlah pembayaran valid, serta nomor referensi telah diisi dan belum pernah digunakan. Sistem juga mencatat akun petugas keuangan yang melakukan pencatatan.

### 8.5 Hak Akses Histori Pembayaran

**Divisi Keuangan:**

- Melihat histori pembayaran.
- Mencatat histori pembayaran.
- Melihat tanggal, jumlah, dan status pembayaran.

**Pensiunan:**

- Melihat histori pembayaran miliknya sendiri.
- Tidak dapat melihat histori milik pensiunan lain.
- Tidak dapat mengubah data histori pembayaran.

### 8.6 Batasan Fitur Histori Pembayaran

Pada struktur database saat ini:

- Belum tersedia kolom periode pembayaran khusus.
- Belum tersedia snapshot nama bank dan nomor rekening pada saat pembayaran.
- Belum tersedia kolom alasan kegagalan pembayaran atau waktu pemrosesan khusus.
- Belum ada constraint untuk mencegah pembayaran berstatus `Berhasil` lebih dari satu kali untuk NIP dan periode yang sama.

Jika laporan periodik atau pencegahan pembayaran ganda diperlukan, definisi periode dan aturan validasinya perlu disepakati terlebih dahulu.

---

## 9. Skenario Pengujian (Acceptance Test)

### 9.1 Pengujian Login dan Hak Akses

| No. | Skenario Pengujian                                | Hasil yang Diharapkan                        |
| --- | ------------------------------------------------- | -------------------------------------------- |
| 1   | Pengguna memasukkan email dan password yang benar | Sistem berhasil melakukan login              |
| 2   | Pengguna memasukkan password yang salah           | Sistem menolak login                         |
| 3   | Pengguna dengan role HRD login                    | Sistem menampilkan dashboard HRD             |
| 4   | Pengguna dengan role keuangan login               | Sistem menampilkan dashboard Divisi Keuangan |
| 5   | Pengguna dengan role pensiunan login              | Sistem menampilkan dashboard pensiunan       |
| 6   | Pensiunan mencoba mengakses fitur HRD             | Sistem menolak akses                         |

### 9.2 Pengujian Pengelolaan Data Pensiunan

| No. | Skenario Pengujian                      | Hasil yang Diharapkan                   |
| --- | --------------------------------------- | --------------------------------------- |
| 1   | HRD melihat daftar pensiunan            | Sistem menampilkan data pensiunan       |
| 2   | HRD mencari berdasarkan NIP             | Sistem menampilkan data sesuai NIP      |
| 3   | HRD mencari berdasarkan nama            | Sistem menampilkan data sesuai nama     |
| 4   | HRD menambahkan data dengan lengkap     | Sistem menyimpan data pensiunan         |
| 5   | HRD memasukkan NIP yang sudah terdaftar | Sistem menolak data dengan NIP duplikat |
| 6   | HRD memperbarui data pensiunan          | Sistem menyimpan perubahan data         |
| 7   | HRD memperbarui status pensiunan        | Sistem memperbarui status               |

### 9.3 Pengujian Data Gaji dan Aturan

| No. | Skenario Pengujian                                     | Hasil yang Diharapkan                                       |
| --- | ------------------------------------------------------ | ----------------------------------------------------------- |
| 1   | Data gaji tersedia untuk NIP                           | Sistem dapat mengambil total gaji                          |
| 2   | Data gaji tidak tersedia                               | Sistem menampilkan informasi bahwa data gaji belum tersedia |
| 3   | Aturan perhitungan tersedia                            | Sistem dapat mengambil aturan yang sesuai                   |
| 4   | Masa kerja berada pada batas minimum aturan            | Sistem memilih aturan yang sesuai                           |
| 5   | Masa kerja berada pada batas maksimum aturan           | Sistem memilih aturan berikutnya jika tersedia              |
| 6   | Aturan tidak ditemukan                                 | Sistem menolak proses perhitungan                           |
| 7   | Tanggal perhitungan berada di luar masa berlaku aturan | Sistem menolak penggunaan aturan tersebut                   |

### 9.4 Pengujian Perhitungan Dana Pensiun

| No. | Skenario Pengujian                   | Hasil yang Diharapkan                           |
| --- | ------------------------------------ | ----------------------------------------------- |
| 1   | Data gaji dan aturan tersedia        | Sistem dapat menghitung dana pensiun            |
| 2   | Masa kerja 10 tahun 5 bulan          | Sistem membulatkan menjadi 10 tahun             |
| 3   | Masa kerja 10 tahun 6 bulan          | Sistem membulatkan menjadi 11 tahun             |
| 4   | Masa kerja 10 tahun 7 bulan          | Sistem membulatkan menjadi 11 tahun             |
| 5   | Sistem menghitung nominal UP         | Sistem menghasilkan nominal UP sesuai rumus     |
| 6   | Sistem menghitung nominal UPMK       | Sistem menghasilkan nominal UPMK sesuai rumus   |
| 7   | Sistem menghitung total dana pensiun | Sistem menjumlahkan nominal UP dan UPMK         |
| 8   | Perhitungan berhasil                 | Sistem menyimpan hasil ke `perhitungan_pensiun` |
| 9   | Data gaji atau aturan tidak tersedia | Sistem menolak proses perhitungan               |

### 9.5 Pengujian Histori Pembayaran

| No. | Skenario Pengujian                                    | Hasil yang Diharapkan                              |
| --- | ----------------------------------------------------- | -------------------------------------------------- |
| 1   | Divisi Keuangan mencatat pembayaran dengan data valid | Sistem menyimpan histori pembayaran                |
| 2   | Petugas memasukkan NIP yang tidak terdaftar           | Sistem menolak pencatatan                          |
| 3   | Petugas memasukkan jumlah pembayaran                  | Sistem menyimpan jumlah pembayaran                 |
| 4   | Petugas memilih status Berhasil                       | Sistem menyimpan status Berhasil                   |
| 5   | Petugas memilih status Gagal                          | Sistem menyimpan status Gagal                      |
| 6   | Petugas memilih status Diproses                       | Sistem menyimpan status Diproses                   |
| 7   | Pensiunan membuka histori pembayaran                  | Sistem menampilkan histori miliknya                |
| 8   | Pensiunan mencoba melihat histori pensiunan lain      | Sistem menolak akses                               |
| 9   | Histori pembayaran belum tersedia                     | Sistem menampilkan pesan bahwa data belum tersedia |

---

## 10. Hal yang Perlu Dikonfirmasi Sebelum Implementasi

Beberapa keputusan berikut perlu disepakati oleh tim agar implementasi konsisten:

1. **Periode pembayaran:** tentukan definisi periode yang akan digunakan untuk laporan pembayaran.
2. **Pembayaran ganda:** tentukan apakah satu pensiunan hanya boleh memiliki satu pembayaran berstatus `Berhasil` dalam satu periode. Jika iya, database dan validasi aplikasi perlu mendukung aturan tersebut.
3. **Informasi tambahan pembayaran:** konfirmasi apakah tim membutuhkan penyimpanan snapshot rekening, alasan kegagalan pembayaran, atau waktu pemrosesan khusus.

Hal-hal di atas merupakan kebutuhan yang belum tercakup pada struktur database saat ini, bukan fitur yang sudah tersedia.

**Akhir Dokumen PRD**
