@php
    $namaPetugas ??= auth()->user()->nama ?? 'Dinda Anggraini';
    $formAction ??= route('preview.keuangan.perhitungan.store');
    $data = require resource_path('views/keuangan/partials/preview_data.php');

    $aturanList ??= $data['aturan_perhitungan'];

    $kandidatPensiunan ??= [
        ['id_gaji' => 11, 'nip' => '198501011', 'nama' => 'Farhan Nugraha', 'golongan' => 'III/c', 'jabatan' => 'Asisten', 'pokok' => 5500000, 'tunjangan' => 1500000, 'total_upah' => 7000000, 'tanggal_masuk' => '1998-04-01', 'tanggal_pensiunan' => '2021-04-01', 'masa_kerja' => 276],
        ['id_gaji' => 12, 'nip' => '198501012', 'nama' => 'Laras Wulandari', 'golongan' => 'IV/a', 'jabatan' => 'Manajer Senior', 'pokok' => 15000000, 'tunjangan' => 5000000, 'total_upah' => 20000000, 'tanggal_masuk' => '1990-08-01', 'tanggal_pensiunan' => '2020-08-01', 'masa_kerja' => 360],
        ['id_gaji' => 13, 'nip' => '198501013', 'nama' => 'Fajar Ramadhan', 'golongan' => 'III/d', 'jabatan' => 'Manajer Proyek', 'pokok' => 14000000, 'tunjangan' => 5000000, 'total_upah' => 19000000, 'tanggal_masuk' => '1994-01-01', 'tanggal_pensiunan' => '2022-01-01', 'masa_kerja' => 336],
        ['id_gaji' => 14, 'nip' => '198501014', 'nama' => 'Ayu Permatasari', 'golongan' => 'III/b', 'jabatan' => 'Kepala Bagian', 'pokok' => 12000000, 'tunjangan' => 4000000, 'total_upah' => 16000000, 'tanggal_masuk' => '1993-11-01', 'tanggal_pensiunan' => '2021-11-01', 'masa_kerja' => 336],
        ['id_gaji' => 15, 'nip' => '198501015', 'nama' => 'Hendra Saputra', 'golongan' => 'IV/b', 'jabatan' => 'Spesialis', 'pokok' => 10000000, 'tunjangan' => 3000000, 'total_upah' => 13000000, 'tanggal_masuk' => '1995-05-01', 'tanggal_pensiunan' => '2019-05-01', 'masa_kerja' => 288],
        ['id_gaji' => 1, 'nip' => '198501001', 'nama' => 'Bambang Wijaya', 'golongan' => 'IV/a', 'jabatan' => 'Kepala Grup Senior', 'pokok' => 25000000, 'tunjangan' => 10000000, 'total_upah' => 35000000, 'tanggal_masuk' => '1987-01-01', 'tanggal_pensiunan' => '2020-01-01', 'masa_kerja' => 396],
        ['id_gaji' => 2, 'nip' => '198501002', 'nama' => 'Siti Rahmawati', 'golongan' => 'III/d', 'jabatan' => 'Kepala Grup', 'pokok' => 22000000, 'tunjangan' => 8000000, 'total_upah' => 30000000, 'tanggal_masuk' => '1989-03-01', 'tanggal_pensiunan' => '2021-03-01', 'masa_kerja' => 384],
    ];

    $daftarPerhitungan ??= [
        ['id_perhitungan' => 1, 'nip' => '198501001', 'nama' => 'Bambang Wijaya', 'golongan' => 'IV/a', 'masa_kerja_bulat' => 33, 'total_upah_fmt' => 'Rp 35.000.000', 'up_fmt' => 'Rp 630.000.000', 'upmk_fmt' => 'Rp 350.000.000', 'total_fmt' => 'Rp 980.000.000', 'status_bayar' => 'Sudah Disetujui'],
        ['id_perhitungan' => 2, 'nip' => '198501002', 'nama' => 'Siti Rahmawati', 'golongan' => 'III/d', 'masa_kerja_bulat' => 32, 'total_upah_fmt' => 'Rp 30.000.000', 'up_fmt' => 'Rp 540.000.000', 'upmk_fmt' => 'Rp 300.000.000', 'total_fmt' => 'Rp 840.000.000', 'status_bayar' => 'Sudah Disetujui'],
        ['id_perhitungan' => 11, 'nip' => '198501011', 'nama' => 'Farhan Nugraha', 'golongan' => 'III/c', 'masa_kerja_bulat' => 23, 'total_upah_fmt' => 'Rp 7.000.000', 'up_fmt' => 'Rp 126.000.000', 'upmk_fmt' => 'Rp 56.000.000', 'total_fmt' => 'Rp 182.000.000', 'status_bayar' => 'Belum Diajukan'],
        ['id_perhitungan' => 12, 'nip' => '198501012', 'nama' => 'Laras Wulandari', 'golongan' => 'IV/a', 'masa_kerja_bulat' => 30, 'total_upah_fmt' => 'Rp 20.000.000', 'up_fmt' => 'Rp 360.000.000', 'upmk_fmt' => 'Rp 200.000.000', 'total_fmt' => 'Rp 560.000.000', 'status_bayar' => 'Belum Diajukan'],
        ['id_perhitungan' => 13, 'nip' => '198501013', 'nama' => 'Fajar Ramadhan', 'golongan' => 'III/d', 'masa_kerja_bulat' => 28, 'total_upah_fmt' => 'Rp 19.000.000', 'up_fmt' => 'Rp 342.000.000', 'upmk_fmt' => 'Rp 190.000.000', 'total_fmt' => 'Rp 532.000.000', 'status_bayar' => 'Belum Diajukan'],
        ['id_perhitungan' => 14, 'nip' => '198501014', 'nama' => 'Ayu Permatasari', 'golongan' => 'III/b', 'masa_kerja_bulat' => 28, 'total_upah_fmt' => 'Rp 16.000.000', 'up_fmt' => 'Rp 288.000.000', 'upmk_fmt' => 'Rp 160.000.000', 'total_fmt' => 'Rp 448.000.000', 'status_bayar' => 'Belum Diajukan'],
        ['id_perhitungan' => 15, 'nip' => '198501015', 'nama' => 'Hendra Saputra', 'golongan' => 'IV/b', 'masa_kerja_bulat' => 24, 'total_upah_fmt' => 'Rp 13.000.000', 'up_fmt' => 'Rp 234.000.000', 'upmk_fmt' => 'Rp 130.000.000', 'total_fmt' => 'Rp 364.000.000', 'status_bayar' => 'Belum Diajukan'],
    ];

    $ringkasan ??= [
        'total_terhitung' => 20,
        'belum_dicatat' => 10,
        'total_belum_dicatat_fmt' => 'Rp 4,30 M',
        'jumlah_aturan' => count($aturanList),
    ];
@endphp

@extends('layouts.app')

@section('title', 'Perhitungan Pensiun - JM RetirePlan')

@section('sidebar')
    @include('keuangan.partials.sidebar', [
        'activeMenu' => 'perhitungan',
        'namaPetugas' => $namaPetugas,
    ])
@endsection

@section('content')
    <div data-perhitungan-page data-rules='@json($aturanList)'>
        <header class="dash-header">
            <div>
                <h1 class="dash-greeting">Perhitungan Dana Pensiun</h1>
                <p class="dash-subtitle">Hitung hak Uang Pesangon (UP) dan UPMK berdasarkan gaji serta aturan masa kerja.</p>
            </div>

            <div class="dash-header-actions">
                <a href="#tabel-aturan" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.65rem;">
                    <x-icon name="file-text" :size="18" />
                    <span>Referensi Aturan ({{ $ringkasan['jumlah_aturan'] }})</span>
                </a>
            </div>
        </header>

        @if (session('status'))
            <x-alert type="success" :message="session('status')" />
        @endif

        @if ($errors->hasAny(['aturan', 'gaji', 'tanggal_masuk', 'tanggal_pensiunan']))
            <x-alert
                type="danger"
                :message="$errors->first('aturan') ?: ($errors->first('gaji') ?: ($errors->first('tanggal_masuk') ?: $errors->first('tanggal_pensiunan')))"
            />
        @endif

        {{-- 3 Kartu Ringkas --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan perhitungan pensiun">
            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--ocean">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--ocean">
                            <x-icon name="calculator" :size="20" />
                        </div>
                        <p class="kpi-label">Total Data Terhitung</p>
                        <p class="kpi-value mb-1">{{ $ringkasan['total_terhitung'] }} Pensiunan</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Total data terhitung</p>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--amber">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--amber">
                            <x-icon name="clock" :size="20" />
                        </div>
                        <p class="kpi-label">Belum Masuk Rekap Pencairan</p>
                        <p class="kpi-value mb-1">{{ $ringkasan['belum_dicatat'] }} Data ({{ $ringkasan['total_belum_dicatat_fmt'] }})</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Siap disetujui untuk pencairan</p>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="kpi-card kpi-card--navy">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--navy">
                            <x-icon name="check-circle" :size="20" />
                        </div>
                        <p class="kpi-label">Skema Aturan Aktif</p>
                        <p class="kpi-value mb-1">{{ $ringkasan['jumlah_aturan'] }} Tier Masa Kerja</p>
                        <p class="kpi-meta kpi-meta--up mb-0">Berlaku mulai 01 Jan 2025</p>
                    </div>
                </article>
            </div>
        </section>

        {{-- Form Hitung + Panel Pratinjau Kalkulasi --}}
        <section class="row g-3 mb-4" aria-label="Formulir dan pratinjau kalkulasi pensiun">
            <div class="col-12 col-lg-7">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="calculator" :size="19" />
                            <span>Formulir Perhitungan UP &amp; UPMK</span>
                        </h2>
                        <span class="dash-panel-chip">Kalkulasi Otomatis</span>
                    </div>

                    <form method="POST" action="{{ $formAction }}" novalidate>
                        @csrf
                        <input type="hidden" name="id_gaji" value="{{ old('id_gaji', 11) }}" data-calc-id-gaji>
                        <input type="hidden" name="id_aturan" value="{{ old('id_aturan', 24) }}" data-calc-aturan-id>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nip" class="dash-form-label">Pilih Pensiunan (NIP)</label>
                                <select id="nip" name="nip" class="form-select dash-input @error('nip') is-invalid @enderror" data-calc-select>
                                    @foreach ($kandidatPensiunan as $item)
                                        <option
                                            value="{{ $item['nip'] }}"
                                            @selected(old('nip') == $item['nip'])
                                            data-id-gaji="{{ $item['id_gaji'] }}"
                                            data-nama="{{ $item['nama'] }}"
                                            data-golongan="{{ $item['golongan'] }}"
                                            data-jabatan="{{ $item['jabatan'] }}"
                                            data-pokok="{{ $item['pokok'] }}"
                                            data-tunjangan="{{ $item['tunjangan'] }}"
                                            data-total-upah="{{ $item['total_upah'] }}"
                                            data-tgl-masuk="{{ $item['tanggal_masuk'] }}"
                                            data-tgl-pensiun="{{ $item['tanggal_pensiunan'] }}"
                                            data-masa-kerja="{{ $item['masa_kerja'] }}"
                                        >
                                            {{ $item['nip'] }} — {{ $item['nama'] }} ({{ $item['jabatan'] }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('nip')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="jabatanInfo" class="dash-form-label">Jabatan Terakhir</label>
                                <input id="jabatanInfo" type="text" class="form-control dash-input" readonly data-calc-jabatan>
                            </div>

                            <div class="col-6 col-md-4">
                                <label for="pokokInfo" class="dash-form-label">Gaji Pokok</label>
                                <input id="pokokInfo" type="text" class="form-control dash-input" readonly data-calc-pokok>
                            </div>

                            <div class="col-6 col-md-4">
                                <label for="tunjanganInfo" class="dash-form-label">Tunjangan</label>
                                <input id="tunjanganInfo" type="text" class="form-control dash-input" readonly data-calc-tunjangan>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="tglMasukInfo" class="dash-form-label">Tgl. Masuk</label>
                                <input id="tglMasukInfo" type="text" class="form-control dash-input" readonly data-calc-tgl-masuk>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="tglPensiunInfo" class="dash-form-label">Tgl. Pensiun</label>
                                <input id="tglPensiunInfo" type="text" class="form-control dash-input" readonly data-calc-tgl-pensiun>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="masa_kerja" class="dash-form-label">Aktual (Bln)</label>
                                <input id="masa_kerja" name="masa_kerja" type="number" min="0" value="{{ old('masa_kerja', 276) }}" class="form-control dash-input" readonly data-calc-masa-kerja>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="masa_kerja_bulat" class="dash-form-label">Bulat (Thn)</label>
                                <input id="masa_kerja_bulat" name="masa_kerja_bulat" type="number" min="0" value="{{ old('masa_kerja_bulat', 23) }}" class="form-control dash-input" readonly data-calc-masa-bulat>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="total_upah" class="dash-form-label">Total Upah Dasar (Rp)</label>
                                <input
                                    id="total_upah"
                                    name="total_upah"
                                    type="number"
                                    min="0"
                                    step="1000"
                                    value="{{ old('total_upah', 7000000) }}"
                                    class="form-control dash-input @error('total_upah') is-invalid @enderror"
                                    data-calc-total-upah
                                >
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="tanggal" class="dash-form-label">Tanggal Perhitungan</label>
                                <input
                                    id="tanggal"
                                    name="tanggal"
                                    type="date"
                                    value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                                    class="form-control dash-input @error('tanggal') is-invalid @enderror"
                                    data-calc-tanggal
                                >
                                @error('tanggal')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="bulan_up" class="dash-form-label">Bulan UP</label>
                                <input id="bulan_up" name="bulan_up" type="number" min="0" value="{{ old('bulan_up', 9) }}" class="form-control dash-input" data-calc-bulan-up>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="faktor_up" class="dash-form-label">Faktor UP</label>
                                <input id="faktor_up" name="faktor_up" type="number" step="0.01" min="0" value="{{ old('faktor_up', '2.00') }}" class="form-control dash-input" data-calc-faktor-up>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="bulan_upmk" class="dash-form-label">Bulan UPMK</label>
                                <input id="bulan_upmk" name="bulan_upmk" type="number" min="0" value="{{ old('bulan_upmk', 8) }}" class="form-control dash-input" data-calc-bulan-upmk>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="faktor_upmk" class="dash-form-label">Faktor UPMK</label>
                                <input id="faktor_upmk" name="faktor_upmk" type="number" step="0.01" min="0" value="{{ old('faktor_upmk', '1.00') }}" class="form-control dash-input" data-calc-faktor-upmk>
                            </div>

                            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                                <button type="submit" class="btn btn-warning btn-login-primary px-4" style="min-height: 2.85rem;">
                                    <x-icon name="calculator" :size="18" />
                                    <span>Simpan Hasil Perhitungan</span>
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-login-outline px-3" style="min-height: 2.85rem;" data-calc-reset>
                                    <x-icon name="refresh" :size="17" />
                                    <span>Reset</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <aside class="calc-preview-card" aria-label="Ringkasan hasil kalkulasi sementara">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <span class="calc-preview-badge">Pratinjau Kalkulasi</span>
                            <span class="small opacity-75" data-preview-tier>Aturan #24</span>
                        </div>

                        <h3 class="h4 fw-bold mb-1" data-preview-name>Farhan Nugraha</h3>
                        <p class="small opacity-75 mb-0" data-preview-meta>NIP 198501011 · Gol. III/c · Aktual 276 bln → Bulat 23 thn (276 bln)</p>

                        <div class="calc-step-list">
                            <div class="calc-step-row">
                                <div>
                                    <div class="calc-step-title">Dasar Total Upah</div>
                                    <div class="calc-step-formula">Gaji Pokok + Tunjangan</div>
                                </div>
                                <div class="calc-step-amount" data-preview-upah>Rp 7.000.000</div>
                            </div>

                            <div class="calc-step-row">
                                <div>
                                    <div class="calc-step-title">Uang Pesangon (UP)</div>
                                    <div class="calc-step-formula" data-preview-up-formula>Rp 7.000.000 × 9 bln × 2.00</div>
                                </div>
                                <div class="calc-step-amount" data-preview-up>Rp 126.000.000</div>
                            </div>

                            <div class="calc-step-row">
                                <div>
                                    <div class="calc-step-title">Uang Penghargaan (UPMK)</div>
                                    <div class="calc-step-formula" data-preview-upmk-formula>Rp 7.000.000 × 8 bln × 1.00</div>
                                </div>
                                <div class="calc-step-amount" data-preview-upmk>Rp 56.000.000</div>
                            </div>
                        </div>

                        <p class="small opacity-75 mb-0">
                            Aturan pembulatan: sisa 0–5 bulan ke bawah, sisa 6–11 bulan ke atas.
                        </p>
                    </div>

                    <div class="calc-total-box mt-3">
                        <div class="small text-white-50 fw-semibold mb-1">Total Dana Pensiun (UP + UPMK)</div>
                        <div class="calc-total-amount" data-preview-total>Rp 182.000.000</div>
                    </div>
                </aside>
            </div>
        </section>

        {{-- Tabel Daftar Perhitungan --}}
        <section class="dash-panel mb-4" data-table-filter aria-label="Daftar hasil perhitungan pensiun">
            <div class="dash-panel-header flex-wrap">
                <h2 class="dash-panel-title">
                    <x-icon name="file-text" :size="19" />
                    <span>Daftar Hasil Perhitungan Pensiun</span>
                </h2>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="dash-search-box">
                        <x-icon name="search" :size="16" />
                        <input type="search" placeholder="Cari nama atau NIP..." aria-label="Cari nama atau NIP pensiunan" data-filter-search>
                    </div>

                    <select class="form-select dash-input" style="width: auto; min-height: 2.6rem;" aria-label="Filter status persetujuan" data-filter-status>
                        <option value="all">Semua Status</option>
                        <option value="belum">Belum Diajukan</option>
                        <option value="sudah">Sudah Disetujui</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pensiunan</th>
                            <th>Masa Kerja</th>
                            <th>Total Upah</th>
                            <th>UP</th>
                            <th>UPMK</th>
                            <th>Total Pensiun</th>
                            <th>Status Rekap</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPerhitungan as $row)
                            @php
                                $isRecorded = in_array($row['status_bayar'], ['Sudah Disetujui', 'Sudah Dicatat'], true);
                            @endphp
                            <tr
                                data-filter-row
                                data-search-text="{{ $row['nip'] . ' ' . $row['nama'] . ' ' . $row['golongan'] }}"
                                data-status="{{ $isRecorded ? 'sudah' : 'belum' }}"
                            >
                                <td class="fw-semibold text-nowrap">#{{ $row['id_perhitungan'] }}</td>
                                <td>
                                    <div class="fw-bold">{{ $row['nama'] }}</div>
                                    <div class="text-muted small">NIP {{ $row['nip'] }} · Gol. {{ $row['golongan'] }}</div>
                                </td>
                                <td class="text-nowrap">{{ $row['masa_kerja_bulat'] }} Tahun</td>
                                <td class="text-nowrap">{{ $row['total_upah_fmt'] }}</td>
                                <td class="text-nowrap">{{ $row['up_fmt'] }}</td>
                                <td class="text-nowrap">{{ $row['upmk_fmt'] }}</td>
                                <td class="fw-bold text-nowrap">{{ $row['total_fmt'] }}</td>
                                <td>
                                    <span class="status-pill {{ $isRecorded ? 'status-pill--berhasil' : 'status-pill--belum' }}">
                                        {{ $row['status_bayar'] }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-outline-primary btn-dash-sm" data-calc-fill="{{ $row['nip'] }}">
                                        Simulasikan
                                    </button>
                                    @if (!$isRecorded)
                                        <a href="{{ auth()->check() && Route::has('keuangan.pembayaran.create') ? route('keuangan.pembayaran.create', ['nip' => $row['nip']]) : route('preview.keuangan.pembayaran.create', ['nip' => $row['nip']]) }}" class="btn btn-warning btn-dash-sm ms-1">
                                            Setujui Pencairan
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr class="d-none" data-filter-empty>
                            <td colspan="9" class="text-center text-muted py-4">
                                Tidak ada data perhitungan yang cocok dengan pencarian atau filter Anda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Referensi Lengkap 25 Baris Aturan Perhitungan --}}
        <section class="dash-panel" id="tabel-aturan" aria-label="Referensi aturan perhitungan masa kerja">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">
                    <x-icon name="bar-chart" :size="19" />
                    <span>Referensi Aturan Perhitungan (UP &amp; UPMK)</span>
                </h2>
                <span class="dash-panel-chip">{{ $ringkasan['jumlah_aturan'] }} Aturan Masa Kerja</span>
            </div>

            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Rentang Masa Kerja</th>
                            <th>Bulan UP</th>
                            <th>Faktor UP</th>
                            <th>Bulan UPMK</th>
                            <th>Faktor UPMK</th>
                            <th>Masa Berlaku</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aturanList as $rule)
                            <tr>
                                <td class="fw-semibold">#{{ $rule['id_aturan'] }}</td>
                                <td>
                                    {{ $rule['min_bulan'] }}
                                    {{ $rule['max_bulan'] ? '– ' . $rule['max_bulan'] . ' bulan' : 'bulan ke atas' }}
                                </td>
                                <td>{{ $rule['bulan_up'] }} bulan</td>
                                <td>{{ number_format((float) $rule['faktor_up'], 2) }}×</td>
                                <td>{{ $rule['bulan_upmk'] }} bulan</td>
                                <td>{{ number_format((float) $rule['faktor_upmk'], 2) }}×</td>
                                <td class="small text-muted">{{ $rule['mulai'] }} s.d. {{ $rule['sampai'] ?? 'Seterusnya' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
