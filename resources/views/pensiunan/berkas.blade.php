@php
    use App\Models\BerkasPensiunan;
    use App\Services\PensiunanPortalService;

    $namaPensiunan = $pensiunan?->nama ?? $user->nama;
    $jumlahHistori ??= 0;
    $jumlahBerkasMenunggu ??= $ringkasanBerkas['menunggu'] ?? 0;
    $totalWajib = $ringkasanBerkas['wajib_total'] ?? count(BerkasPensiunan::JENIS_OPTIONS);
    $terunggahUnik = $ringkasanBerkas['terunggah_unik'] ?? 0;
@endphp

@extends('layouts.app')

@section('title', 'Pemberkasan Pensiunan - JM RetirePlan')

@section('sidebar')
    @include('pensiunan.partials.sidebar', [
        'activeMenu' => 'berkas',
        'namaPensiunan' => $namaPensiunan,
        'jumlahHistori' => $jumlahHistori,
        'jumlahBerkasMenunggu' => $jumlahBerkasMenunggu,
    ])
@endsection

@section('content')
    <header class="dash-header">
        <div>
            <h1 class="dash-greeting">Pemberkasan Pensiunan</h1>
            <p class="dash-subtitle">
                @if ($pensiunan)
                    Unggah berkas persyaratan untuk verifikasi HRD dan proses pendataan dana pensiun NIP {{ $pensiunan->nip }}
                @else
                    Unggah berkas persyaratan verifikasi kepesertaan pensiunan
                @endif
            </p>
        </div>

        <div class="dash-header-actions no-print">
            <a href="{{ route('dashboard.pensiunan') }}" class="btn btn-outline-primary btn-dash-sm px-3 py-2">
                <x-icon name="arrow-left" :size="16" />
                <span>Kembali ke Ringkasan</span>
            </a>
        </div>
    </header>

    <x-hrd-flash-alert />

    @if (! $pensiunan)
        <div class="alert alert-warning d-flex align-items-start gap-2 mb-4" role="alert">
            <x-icon name="alert-circle" :size="20" class="flex-shrink-0 mt-1" />
            <div>
                <strong>Data Kepesertaan Belum Terhubung</strong>
                <div class="small">
                    Akun pengguna <strong>{{ $user->email }}</strong> belum tertaut dengan data pensiunan pada sistem. Silakan hubungi bagian HRD sebelum mengunggah berkas.
                </div>
            </div>
        </div>
    @else
        {{-- Ringkasan Status Pemberkasan --}}
        <section class="row g-3 mb-4" aria-label="Ringkasan status berkas">
            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--ocean">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--ocean">
                            <x-icon name="file-text" :size="20" />
                        </div>
                        <p class="kpi-label">Kelengkapan Jenis</p>
                        <p class="kpi-value mb-1">{{ $terunggahUnik }}/{{ $totalWajib }}</p>
                        <p class="kpi-meta mb-0">{{ $ringkasanBerkas['total'] }} total unggahan</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--amber">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--amber">
                            <x-icon name="clock" :size="20" />
                        </div>
                        <p class="kpi-label">Menunggu Verifikasi</p>
                        <p class="kpi-value mb-1">{{ $ringkasanBerkas['menunggu'] }}</p>
                        <p class="kpi-meta kpi-meta--warn mb-0">Sedang ditinjau HRD</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--success">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--success">
                            <x-icon name="check-circle" :size="20" />
                        </div>
                        <p class="kpi-label">Disetujui HRD</p>
                        <p class="kpi-value mb-1">{{ $ringkasanBerkas['disetujui'] }}</p>
                        <p class="kpi-meta kpi-meta--up mb-0">Berkas dinyatakan valid</p>
                    </div>
                </article>
            </div>

            <div class="col-6 col-xl-3">
                <article class="kpi-card kpi-card--navy">
                    <div>
                        <div class="kpi-icon-badge kpi-icon-badge--navy">
                            <x-icon name="alert-circle" :size="20" />
                        </div>
                        <p class="kpi-label">Perlu Revisi</p>
                        <p class="kpi-value mb-1">{{ $ringkasanBerkas['ditolak'] }}</p>
                        <p class="kpi-meta mb-0">Berkas ditolak / perlu ulang</p>
                    </div>
                </article>
            </div>
        </section>

        {{-- Form Upload & Checklist Kelengkapan --}}
        <section class="row g-3 mb-4" aria-label="Unggah dan kelengkapan berkas pensiunan">
            <div class="col-12 col-lg-5" id="form-upload-berkas">
                <div class="dash-panel h-100">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="upload" :size="19" />
                            <span>Unggah Berkas Baru</span>
                        </h2>
                        <span class="dash-panel-chip">Maks. 5 MB</span>
                    </div>

                    <form method="POST" action="{{ route('pensiunan.berkas.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="jenis_berkas" class="dash-form-label">Jenis Berkas <span class="text-danger">*</span></label>
                            <select
                                id="jenis_berkas"
                                name="jenis_berkas"
                                class="form-select dash-input @error('jenis_berkas') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih jenis berkas...</option>
                                @foreach ($checklist as $item)
                                    <option
                                        value="{{ $item['jenis_berkas'] }}"
                                        @selected(old('jenis_berkas') === $item['jenis_berkas'])
                                    >
                                        {{ $item['jenis_berkas'] }}
                                        @if (! $item['bisa_upload'])
                                            ({{ $item['status'] }})
                                        @elseif ($item['status'] === 'Ditolak')
                                            (Perlu Unggah Ulang)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_berkas')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file_berkas" class="dash-form-label">Pilih File <span class="text-danger">*</span></label>
                            <input
                                id="file_berkas"
                                type="file"
                                name="file"
                                class="form-control dash-input @error('file') is-invalid @enderror"
                                accept=".pdf,.jpg,.jpeg,.png"
                                required
                            >
                            <div class="form-text">
                                Format yang diterima: PDF, JPG, JPEG, atau PNG. Ukuran maksimal 5 MB. Berkas disimpan secara privat dan hanya dapat diakses oleh pemilik akun serta petugas berwenang.
                            </div>
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="dash-form-label">Keterangan (Opsional)</label>
                            <textarea
                                id="keterangan"
                                name="keterangan"
                                rows="3"
                                maxlength="500"
                                class="form-control dash-input @error('keterangan') is-invalid @enderror"
                                placeholder="Tambahkan catatan singkat bila diperlukan, misalnya pembaruan nomor rekening atau keterangan SK..."
                            >{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-warning btn-login-primary w-100">
                            <x-icon name="upload" :size="18" />
                            <span>Unggah Berkas</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="dash-panel h-100">
                    <div class="dash-panel-header">
                        <h2 class="dash-panel-title">
                            <x-icon name="shield-check" :size="19" />
                            <span>Checklist Kelengkapan Berkas</span>
                        </h2>
                        <span class="dash-panel-chip">{{ $terunggahUnik }} dari {{ $totalWajib }} jenis</span>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @foreach ($checklist as $item)
                            @php
                                /** @var \App\Models\BerkasPensiunan|null $berkas */
                                $berkas = $item['berkas'];
                            @endphp
                            <div class="period-row-card flex-wrap">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-navy">{{ $item['jenis_berkas'] }}</div>
                                    <div class="small text-muted">
                                        @if ($berkas)
                                            {{ $berkas->nama_file_asli }} · {{ $berkas->ukuran_label }} · Diajukan {{ PensiunanPortalService::formatTanggal($berkas->tanggal_diajukan) }}
                                        @else
                                            Belum ada file yang diunggah
                                        @endif
                                    </div>
                                    @if ($berkas?->isDitolak() && $berkas->catatan_hrd)
                                        <div class="small text-danger mt-1">
                                            Catatan HRD: {{ $berkas->catatan_hrd }}
                                        </div>
                                    @endif
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    @if ($berkas)
                                        <x-hrd-verifikasi-pill :status="$berkas->status" />
                                    @else
                                        <span class="status-pill status-pill--belum">Belum Diunggah</span>
                                    @endif

                                    @if ($item['bisa_upload'])
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary btn-dash-sm"
                                            data-select-jenis="{{ $item['jenis_berkas'] }}"
                                        >
                                            {{ $berkas?->isDitolak() ? 'Upload Ulang' : 'Pilih' }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Tabel Riwayat Berkas yang Diunggah --}}
        <section class="dash-panel" aria-label="Daftar berkas pensiunan yang telah diunggah">
            <div class="dash-panel-header flex-wrap">
                <h2 class="dash-panel-title">
                    <x-icon name="file-text" :size="19" />
                    <span>Daftar Berkas Terunggah</span>
                </h2>
                <span class="dash-panel-chip">{{ $berkasList->count() }} Berkas</span>
            </div>

            @if ($berkasList->isEmpty())
                <div class="text-center text-muted py-5">
                    Belum ada berkas yang diunggah. Gunakan formulir di atas untuk mulai melengkapi berkas persyaratan pensiun Anda.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table dash-table">
                        <thead>
                            <tr>
                                <th>Jenis Berkas</th>
                                <th>Nama File</th>
                                <th>Ukuran</th>
                                <th>Tanggal Diajukan</th>
                                <th>Status</th>
                                <th>Catatan HRD</th>
                                <th class="text-end no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($berkasList as $row)
                                <tr>
                                    <td class="fw-semibold text-navy">{{ $row->jenis_berkas }}</td>
                                    <td>
                                        <div class="fw-semibold text-break">{{ $row->nama_file_asli }}</div>
                                        @if ($row->keterangan)
                                            <div class="small text-muted text-break">{{ $row->keterangan }}</div>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">{{ $row->ukuran_label }}</td>
                                    <td class="text-nowrap">
                                        <x-indonesian-date :date="$row->tanggal_diajukan" />
                                    </td>
                                    <td>
                                        <x-hrd-verifikasi-pill :status="$row->status" />
                                    </td>
                                    <td class="small text-muted">
                                        @if ($row->catatan_hrd)
                                            {{ $row->catatan_hrd }}
                                        @elseif ($row->isDisetujui())
                                            Terverifikasi
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap no-print">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a
                                                href="{{ route('pensiunan.berkas.download', ['id' => $row->id_berkas, 'inline' => 1]) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn btn-outline-primary btn-dash-sm"
                                                aria-label="Lihat berkas {{ $row->jenis_berkas }}"
                                            >
                                                <x-icon name="eye" :size="15" />
                                                <span>Lihat</span>
                                            </a>
                                            <a
                                                href="{{ route('pensiunan.berkas.download', $row->id_berkas) }}"
                                                class="btn btn-outline-primary btn-dash-sm"
                                                aria-label="Unduh berkas {{ $row->jenis_berkas }}"
                                            >
                                                <x-icon name="download" :size="15" />
                                                <span>Unduh</span>
                                            </a>
                                            @if ($row->dapatDihapusOlehPensiunan())
                                                <form
                                                    method="POST"
                                                    action="{{ route('pensiunan.berkas.destroy', $row->id_berkas) }}"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus berkas ini?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-outline-danger btn-dash-sm"
                                                        aria-label="Hapus berkas {{ $row->jenis_berkas }}"
                                                    >
                                                        <x-icon name="trash" :size="15" />
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <script>
            document.querySelectorAll('[data-select-jenis]').forEach((button) => {
                button.addEventListener('click', () => {
                    const select = document.getElementById('jenis_berkas');
                    if (select) {
                        select.value = button.getAttribute('data-select-jenis') || '';
                        select.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        select.focus();
                    }
                });
            });
        </script>
    @endif
@endsection
