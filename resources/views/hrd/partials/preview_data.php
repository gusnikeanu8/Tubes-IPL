<?php

$pensiunan = [
    [
        'nip' => '198501001',
        'nama' => 'Bambang Wijaya',
        'golongan' => 'IV/a',
        'tanggal_pensiunan' => '2020-01-01',
        'status' => 'Aktif',
        'nama_bank' => 'Bank Mandiri',
        'nomor_rekening' => '1000000001',
        'nama_pemilik_rekening' => 'Bambang Wijaya',
    ],
    [
        'nip' => '198501002',
        'nama' => 'Siti Rahmawati',
        'golongan' => 'III/d',
        'tanggal_pensiunan' => '2021-03-01',
        'status' => 'Aktif',
        'nama_bank' => 'BRI',
        'nomor_rekening' => '1000000002',
        'nama_pemilik_rekening' => 'Siti Rahmawati',
    ],
    [
        'nip' => '198501003',
        'nama' => 'Joko Prasetyo',
        'golongan' => 'IV/b',
        'tanggal_pensiunan' => '2019-06-01',
        'status' => 'Pensiun',
        'nama_bank' => 'BNI',
        'nomor_rekening' => '1000000003',
        'nama_pemilik_rekening' => 'Joko Prasetyo',
    ],
    [
        'nip' => '198501004',
        'nama' => 'Ratna Puspitasari',
        'golongan' => 'III/c',
        'tanggal_pensiunan' => '2022-02-01',
        'status' => 'Aktif',
        'nama_bank' => 'BCA',
        'nomor_rekening' => '1000000004',
        'nama_pemilik_rekening' => 'Ratna Puspitasari',
    ],
    [
        'nip' => '198501005',
        'nama' => 'Agus Setiawan',
        'golongan' => 'III/b',
        'tanggal_pensiunan' => '2020-09-01',
        'status' => 'Pensiun',
        'nama_bank' => 'Bank Mandiri',
        'nomor_rekening' => '1000000005',
        'nama_pemilik_rekening' => 'Agus Setiawan',
    ],
    [
        'nip' => '198501006',
        'nama' => 'Melati Kusuma',
        'golongan' => 'IV/a',
        'tanggal_pensiunan' => '2023-01-01',
        'status' => 'Aktif',
        'nama_bank' => 'BRI',
        'nomor_rekening' => '1000000006',
        'nama_pemilik_rekening' => 'Melati Kusuma',
    ],
    [
        'nip' => '198501007',
        'nama' => 'Dedi Kurniawan',
        'golongan' => 'II/d',
        'tanggal_pensiunan' => '2021-07-01',
        'status' => 'Pensiun',
        'nama_bank' => 'BNI',
        'nomor_rekening' => '1000000007',
        'nama_pemilik_rekening' => 'Dedi Kurniawan',
    ],
    [
        'nip' => '198501008',
        'nama' => 'Nia Kartika',
        'golongan' => 'III/d',
        'tanggal_pensiunan' => null,
        'status' => 'Aktif',
        'nama_bank' => 'BCA',
        'nomor_rekening' => '1000000008',
        'nama_pemilik_rekening' => 'Nia Kartika',
    ],
];

// USULAN data tambahan (fitur tambahan bagian C, belum ada di SQL db_pembayaran_pensiunan)
$berkasVerifikasi = [
    [
        'id' => 1,
        'nip' => '198501008',
        'nama' => 'Nia Kartika',
        'jenis_berkas' => 'SK Pensiun',
        'tanggal_diajukan' => '2026-12-06',
        'status' => 'Menunggu',
    ],
    [
        'id' => 2,
        'nip' => '198501004',
        'nama' => 'Ratna Puspitasari',
        'jenis_berkas' => 'Buku Tabungan & Rekening',
        'tanggal_diajukan' => '2026-12-05',
        'status' => 'Menunggu',
    ],
    [
        'id' => 3,
        'nip' => '198501003',
        'nama' => 'Joko Prasetyo',
        'jenis_berkas' => 'Kartu Keluarga',
        'tanggal_diajukan' => '2026-12-03',
        'status' => 'Disetujui',
    ],
    [
        'id' => 4,
        'nip' => '198501005',
        'nama' => 'Agus Setiawan',
        'jenis_berkas' => 'Surat Pengantar Pensiun',
        'tanggal_diajukan' => '2026-12-01',
        'status' => 'Ditolak',
    ],
];

// USULAN notifikasi sesuai fitur HRD (belum ada di SQL db_pembayaran_pensiunan)
$notifikasi = [
    [
        'id' => 1,
        'judul' => 'Berkas baru menunggu verifikasi',
        'pesan' => 'Nia Kartika (NIP 198501008) mengajukan berkas SK Pensiun untuk diperiksa HRD.',
        'waktu' => '10 menit lalu',
        'dibaca' => false,
    ],
    [
        'id' => 2,
        'judul' => 'Verifikasi rekening diajukan',
        'pesan' => 'Ratna Puspitasari (NIP 198501004) mengunggah pembaruan Buku Tabungan & Rekening.',
        'waktu' => '1 jam lalu',
        'dibaca' => false,
    ],
    [
        'id' => 3,
        'judul' => 'Tanggal pensiun belum dilengkapi',
        'pesan' => 'Data Nia Kartika (NIP 198501008) belum memiliki tanggal pensiun.',
        'waktu' => '3 jam lalu',
        'dibaca' => false,
    ],
    [
        'id' => 4,
        'judul' => 'Berkas disetujui HRD',
        'pesan' => 'Berkas Kartu Keluarga milik Joko Prasetyo (NIP 198501003) telah disetujui.',
        'waktu' => '1 hari lalu',
        'dibaca' => true,
    ],
    [
        'id' => 5,
        'judul' => 'Perubahan status peserta tercatat',
        'pesan' => 'Status Agus Setiawan (NIP 198501005) tercatat sebagai Pensiun.',
        'waktu' => '2 hari lalu',
        'dibaca' => true,
    ],
];

$aktifCount = count(array_filter($pensiunan, fn (array $r) => $r['status'] === 'Aktif'));
$pensiunCount = count(array_filter($pensiunan, fn (array $r) => $r['status'] === 'Pensiun'));

$menungguCount = count(array_filter($berkasVerifikasi, fn (array $b) => $b['status'] === 'Menunggu'));
$disetujuiCount = count(array_filter($berkasVerifikasi, fn (array $b) => $b['status'] === 'Disetujui'));
$ditolakCount = count(array_filter($berkasVerifikasi, fn (array $b) => $b['status'] === 'Ditolak'));

$belumDibacaCount = count(array_filter($notifikasi, fn (array $n) => ! $n['dibaca']));

$menungguList = array_values(array_filter($berkasVerifikasi, fn (array $b) => $b['status'] === 'Menunggu'));
$antreanVerifikasi = array_slice($menungguList !== [] ? $menungguList : $berkasVerifikasi, 0, 3);
$pensiunanBaru = array_slice(array_reverse($pensiunan), 0, 3);

return [
    'golongan_options' => [
        'II/d',
        'III/a',
        'III/b',
        'III/c',
        'III/d',
        'IV/a',
        'IV/b',
        'IV/c',
    ],

    // Status sesuai SDD Gambar 25 & 28 (E1)
    'status_options' => [
        'Aktif',
        'Pensiun',
    ],

    'verifikasi_status_options' => [
        'Menunggu',
        'Disetujui',
        'Ditolak',
    ],

    'messages' => [
        'pensiunan_store' => 'Data pensiunan berhasil ditambahkan',
        'pensiunan_update' => 'Data pensiunan berhasil diperbarui',
        'pensiunan_status' => 'Status pensiunan berhasil diperbarui',
        'pensiunan_destroy' => 'Data pensiunan berhasil dihapus',
        'rekening_update' => 'Data rekening berhasil diperbarui',
        'verifikasi_approve' => 'Berkas berhasil disetujui',
        'verifikasi_reject' => 'Berkas berhasil ditolak',
        'notifikasi_read' => 'Notifikasi ditandai sudah dibaca',
        'notifikasi_read_all' => 'Semua notifikasi ditandai sudah dibaca',
        'incomplete_data' => 'Data belum lengkap. Mohon lengkapi data.',
        'empty_pensiunan' => 'Data pensiunan tidak ditemukan.',
        'empty_notifikasi' => 'Belum ada notifikasi.',
        'empty_verifikasi' => 'Belum ada berkas verifikasi.',
    ],

    'pensiunan' => $pensiunan,
    'berkas_verifikasi' => $berkasVerifikasi,
    'notifikasi' => $notifikasi,
    'antrean_verifikasi' => $antreanVerifikasi,
    'pensiunan_baru' => $pensiunanBaru,

    'summary' => [
        'total_pensiunan' => count($pensiunan),
        'aktif_count' => $aktifCount,
        'pensiun_count' => $pensiunCount,
    ],

    'verifikasi_summary' => [
        'menunggu_count' => $menungguCount,
        'disetujui_count' => $disetujuiCount,
        'ditolak_count' => $ditolakCount,
        'total_count' => count($berkasVerifikasi),
    ],

    'jumlah_verifikasi_menunggu' => $menungguCount,
    'jumlah_notifikasi_belum_dibaca' => $belumDibacaCount,
];
