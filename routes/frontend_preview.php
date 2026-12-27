<?php

use App\Services\XlsxExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// =========================================================================
// STUB FRONTEND: pratinjau tampilan Divisi Keuangan & Pensiunan tanpa login.
// Backend dapat menghapus file ini setelah semua rute terhubung ke controller.
// =========================================================================
Route::prefix('preview')->name('preview.')->group(function () {
    Route::get('/keuangan', fn () => view('keuangan.dashboard'))->name('keuangan.dashboard');

    Route::get('/keuangan/perhitungan', fn () => view('keuangan.perhitungan'))->name('keuangan.perhitungan');
    Route::post('/keuangan/perhitungan', function (Request $request) {
        $request->validate([
            'nip' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
        ], [
            'nip.required' => 'NIP pensiunan wajib dipilih.',
            'tanggal.required' => 'Tanggal perhitungan wajib diisi.',
            'tanggal.date' => 'Tanggal perhitungan harus berupa tanggal yang valid.',
        ]);

        return redirect()
            ->route('preview.keuangan.perhitungan')
            ->withInput()
            ->with('status', 'Simulasi pratinjau: hasil perhitungan untuk NIP '.$request->input('nip', '-').' berhasil disimpan ke perhitungan_pensiun.');
    })->name('keuangan.perhitungan.store');

    Route::get('/keuangan/pembayaran', fn () => view('keuangan.pembayaran'))->name('keuangan.pembayaran');
    Route::get('/keuangan/pembayaran/buat', fn () => view('keuangan.buat-pembayaran'))->name('keuangan.pembayaran.create');
    Route::post('/keuangan/pembayaran', function (Request $request) {
        $request->validate([
            'nip' => ['required', 'string'],
            'id_perhitungan' => ['required'],
            'periode_bulan' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'tanggal_disetujui' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ], [
            'nip.required' => 'Pensiunan / NIP wajib dipilih.',
            'id_perhitungan.required' => 'Hasil perhitungan terkait wajib dipilih.',
            'periode_bulan.required' => 'Periode bulan pencairan wajib dipilih.',
            'periode_bulan.regex' => 'Format periode bulan harus YYYY-MM.',
            'tanggal_disetujui.required' => 'Tanggal persetujuan wajib diisi.',
            'tanggal_disetujui.date' => 'Tanggal persetujuan harus berupa tanggal valid.',
            'jumlah.required' => 'Jumlah pencairan wajib diisi.',
            'jumlah.numeric' => 'Jumlah pencairan harus berupa angka.',
            'jumlah.gt' => 'Jumlah pencairan harus lebih besar dari 0.',
        ]);

        return redirect()
            ->route('preview.keuangan.pembayaran.create')
            ->withInput()
            ->with(
                'status',
                'Simulasi pratinjau: pencairan NIP '.$request->input('nip', '-')
                .' untuk periode '.$request->input('periode_bulan', '-')
                .' otomatis disetujui dan siap masuk tabel rekap_pencairan untuk diekspor ke Kantor Pusat.'
            );
    })->name('keuangan.pembayaran.store');

    Route::get('/keuangan/pembayaran/{id}', function (int $id) {
        $data = require resource_path('views/keuangan/partials/preview_data.php');
        $trx = collect($data['rekap_pencairan'])->firstWhere('id', $id) ?? $data['rekap_pencairan'][0];

        return view('keuangan.pembayaran-detail', ['trx' => $trx]);
    })->whereNumber('id')->name('keuangan.pembayaran.show');

    Route::post('/keuangan/pembayaran/{id}/status', function (Request $request, int $id) {
        return redirect()
            ->route('preview.keuangan.pembayaran.show', $id)
            ->with('status', 'Simulasi pratinjau: pencairan #'.$id.' ditandai "Diekspor ke Pusat" dan siap dikirimkan ke bagian keuangan Kantor Pusat.');
    })->whereNumber('id')->name('keuangan.pembayaran.status');

    Route::get('/keuangan/rekap/export-xlsx', function (Request $request, XlsxExportService $xlsxExport) {
        $data = require resource_path('views/keuangan/partials/preview_data.php');
        $periode = trim((string) $request->query('periode', 'all'));
        $status = trim((string) $request->query('status', 'all'));
        $bank = trim((string) $request->query('bank', 'all'));

        $filtered = collect($data['rekap_pencairan'])->filter(function (array $row) use ($periode, $status, $bank): bool {
            if ($periode !== '' && $periode !== 'all' && $row['periode_bulan'] !== $periode) {
                return false;
            }
            if ($status !== '' && $status !== 'all' && strcasecmp($row['status'], $status) !== 0) {
                return false;
            }
            if ($bank !== '' && $bank !== 'all' && strcasecmp($row['nama_bank'], $bank) !== 0) {
                return false;
            }

            return true;
        })->values();

        $rows = [];
        $totalUp = 0;
        $totalUpmk = 0;
        $totalJumlah = 0;

        foreach ($filtered as $idx => $item) {
            $rows[] = [
                $idx + 1,
                $item['periode_bulan'],
                $item['nip'],
                $item['nama'],
                $item['golongan'],
                $item['nama_bank'],
                $item['nomor_rekening'],
                $item['nama_pemilik_rekening'],
                (float) $item['up'],
                (float) $item['upmk'],
                (float) $item['jumlah'],
                $item['tanggal'],
                $item['status'],
                $item['petugas'],
            ];

            $totalUp += (float) $item['up'];
            $totalUpmk += (float) $item['upmk'];
            $totalJumlah += (float) $item['jumlah'];
        }

        $periodeSuffix = ($periode !== '' && $periode !== 'all') ? $periode : 'semua-periode';
        $subtitle = 'Periode: '.(($periode !== '' && $periode !== 'all') ? $periode : 'Semua Periode')
            .' | Dicetak: '.now()->format('d/m/Y H:i')
            .' | Dasar Eksekusi Transfer Kantor Pusat (PT Jasa Marga (Persero) Tbk)';

        $binary = $xlsxExport->generateWorkbook(
            sheetTitle: 'Rekap Pencairan',
            documentHeading: 'REKAP PENCAIRAN DANA PENSIUN KANTOR CABANG',
            subtitle: $subtitle,
            headers: [
                'No',
                'Periode Bulan',
                'NIP',
                'Nama Pensiunan',
                'Golongan',
                'Nama Bank',
                'Nomor Rekening',
                'Nama Pemilik Rekening',
                'Nominal UP (Rp)',
                'Nominal UPMK (Rp)',
                'Total Pencairan (Rp)',
                'Tanggal Disetujui',
                'Status',
                'Petugas Keuangan Cabang',
            ],
            rows: $rows,
            numericColumnIndexes: [8, 9, 10],
            totalsRow: [
                '',
                '',
                '',
                'TOTAL REKAP ('.$filtered->count().' Pensiunan)',
                '',
                '',
                '',
                '',
                $totalUp,
                $totalUpmk,
                $totalJumlah,
                '',
                '',
                '',
            ],
        );

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="Rekap_Pencairan_'.$periodeSuffix.'.xlsx"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    })->name('keuangan.rekap.export-xlsx');

    Route::get('/keuangan/rekening', fn () => view('keuangan.rekening'))->name('keuangan.rekening');
    Route::get('/keuangan/laporan', fn () => view('keuangan.histori'))->name('keuangan.laporan');
    Route::get('/keuangan/histori', fn () => view('keuangan.histori'))->name('keuangan.histori');

    Route::get('/pensiunan', fn () => view('pensiunan.dashboard', [
        'pensiunan' => null,
        'gaji' => null,
        'perhitunganTerbaru' => null,
        'estimasiMasaKerja' => null,
        'proporsi' => ['up_persen' => 0, 'upmk_persen' => 0],
        'rekapPencairan' => collect(),
        'pencairanTerakhir' => null,
        'ringkasanPencairan' => [
            'total_diekspor' => 0.0,
            'total_disetujui' => 0.0,
            'total_diajukan' => 0.0,
            'count_diekspor' => 0,
            'count_disetujui' => 0,
            'count_total' => 0,
        ],
    ]))->name('pensiunan.dashboard');
});
// =========================================================================
// AKHIR STUB FRONTEND
// =========================================================================

// =========================================================================
// STUB FRONTEND HRD: pratinjau tampilan HRD tanpa database.
// Backend dapat mengganti blok ini saat modul HRD terhubung ke controller.
// =========================================================================
Route::prefix('preview/hrd')->name('preview.hrd.')->group(function () {
    $validatePensiunanPayload = static function (Request $request, array $data, string $bagName, ?string $ignoreNip = null): array {
        $existingNips = array_values(array_filter(
            array_column($data['pensiunan'], 'nip'),
            static fn (string $nip) => $nip !== $ignoreNip
        ));

        return $request->validateWithBag($bagName, [
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['required', 'string', 'max:30', Rule::notIn($existingNips)],
            'golongan' => ['required', Rule::in($data['golongan_options'])],
            'status' => ['required', Rule::in($data['status_options'])],
            'tanggal_pensiunan' => ['nullable', 'date'],
            'nama_bank' => ['nullable', 'string', 'max:100'],
            'nomor_rekening' => ['nullable', 'string', 'max:30'],
            'nama_pemilik_rekening' => ['nullable', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.not_in' => 'NIP sudah terdaftar.',
            'golongan.required' => 'Golongan wajib dipilih.',
            'golongan.in' => 'Golongan tidak valid.',
            'status.required' => 'Status Karyawan wajib dipilih.',
            'status.in' => 'Status Karyawan harus Aktif atau Pensiun.',
            'tanggal_pensiunan.date' => 'Tanggal pensiun tidak valid.',
        ]);
    };

    Route::get('/', function () {
        $data = require resource_path('views/hrd/partials/preview_data.php');

        return view('hrd.dashboard', [
            'summary' => $data['summary'],
            'verifikasiSummary' => $data['verifikasi_summary'],
            'antreanVerifikasi' => $data['antrean_verifikasi'],
            'pensiunanBaru' => $data['pensiunan_baru'],
            'jumlahVerifikasiMenunggu' => $data['jumlah_verifikasi_menunggu'],
            'jumlahNotifikasiBelumDibaca' => $data['jumlah_notifikasi_belum_dibaca'],
        ]);
    })->name('dashboard');

    Route::get('/pensiunan', function (Request $request) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $q = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $list = array_values(array_filter($data['pensiunan'], static function (array $row) use ($q, $statusFilter): bool {
            $matchesQuery = $q === '' || stripos($row['nama'], $q) !== false || stripos($row['nip'], $q) !== false;
            $matchesStatus = $statusFilter === '' || strcasecmp($row['status'], $statusFilter) === 0;

            return $matchesQuery && $matchesStatus;
        }));

        return view('hrd.pensiunan', [
            'pensiunanList' => $list,
            'totalPensiunan' => $data['summary']['total_pensiunan'],
            'golonganOptions' => $data['golongan_options'],
            'statusOptions' => $data['status_options'],
            'q' => $q,
            'statusFilter' => $statusFilter,
            'jumlahVerifikasiMenunggu' => $data['jumlah_verifikasi_menunggu'],
            'jumlahNotifikasiBelumDibaca' => $data['jumlah_notifikasi_belum_dibaca'],
        ]);
    })->name('pensiunan.index');

    Route::post('/pensiunan', function (Request $request) use ($validatePensiunanPayload) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $validatePensiunanPayload($request, $data, 'tambahData');

        return redirect()
            ->route('preview.hrd.pensiunan.index')
            ->with('status', $data['messages']['pensiunan_store']);
    })->name('pensiunan.store');

    Route::patch('/pensiunan/{nip}/status', function (Request $request, string $nip) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $request->validate([
            'status' => ['required', 'in:Pensiun'],
        ]);

        return redirect()
            ->route('preview.hrd.pensiunan.index')
            ->with('status', $data['messages']['pensiunan_status']);
    })->name('pensiunan.status');

    Route::patch('/pensiunan/{nip}', function (Request $request, string $nip) use ($validatePensiunanPayload) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $validatePensiunanPayload($request, $data, 'ubahData', $nip);

        return redirect()
            ->route('preview.hrd.pensiunan.index')
            ->with('status', $data['messages']['pensiunan_update']);
    })->name('pensiunan.update');

    Route::delete('/pensiunan/{nip}', function (string $nip) {
        $data = require resource_path('views/hrd/partials/preview_data.php');

        return redirect()
            ->route('preview.hrd.pensiunan.index')
            ->with('status', $data['messages']['pensiunan_destroy']);
    })->name('pensiunan.destroy');

    Route::get('/rekening', function (Request $request) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $q = trim((string) $request->query('q', ''));
        $nipFilter = trim((string) $request->query('nip', ''));

        $list = array_values(array_filter($data['pensiunan'], static function (array $row) use ($q, $nipFilter): bool {
            $matchesQuery = $q === ''
                || stripos($row['nama'], $q) !== false
                || stripos($row['nip'], $q) !== false
                || stripos((string) ($row['nama_bank'] ?? ''), $q) !== false;
            $matchesNip = $nipFilter === '' || $row['nip'] === $nipFilter;

            return $matchesQuery && $matchesNip;
        }));

        return view('hrd.rekening', [
            'rekeningList' => $list,
            'allPensiunan' => $data['pensiunan'],
            'totalRekening' => $data['summary']['total_pensiunan'],
            'q' => $q,
            'nipFilter' => $nipFilter,
            'jumlahVerifikasiMenunggu' => $data['jumlah_verifikasi_menunggu'],
            'jumlahNotifikasiBelumDibaca' => $data['jumlah_notifikasi_belum_dibaca'],
        ]);
    })->name('rekening.index');

    Route::patch('/rekening/{nip}', function (Request $request, string $nip) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $request->validateWithBag('ubahRekening', [
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:30'],
            'nama_pemilik_rekening' => ['required', 'string', 'max:100'],
        ], [
            'nama_bank.required' => 'Nama Bank wajib diisi.',
            'nomor_rekening.required' => 'Nomor Rekening wajib diisi.',
            'nama_pemilik_rekening.required' => 'Nama Pemilik Rekening wajib diisi.',
        ]);

        return redirect()
            ->route('preview.hrd.rekening.index')
            ->with('status', $data['messages']['rekening_update']);
    })->name('rekening.update');

    Route::get('/verifikasi', function (Request $request) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $statusFilter = trim((string) $request->query('status', ''));

        $list = array_values(array_filter($data['berkas_verifikasi'], static function (array $row) use ($statusFilter): bool {
            return $statusFilter === '' || strcasecmp($row['status'], $statusFilter) === 0;
        }));

        return view('hrd.verifikasi', [
            'berkasList' => $list,
            'verifikasiStatusOptions' => $data['verifikasi_status_options'],
            'verifikasiSummary' => $data['verifikasi_summary'],
            'statusFilter' => $statusFilter,
            'jumlahVerifikasiMenunggu' => $data['jumlah_verifikasi_menunggu'],
            'jumlahNotifikasiBelumDibaca' => $data['jumlah_notifikasi_belum_dibaca'],
        ]);
    })->name('verifikasi.index');

    Route::patch('/verifikasi/{id}/decision', function (Request $request, int $id) {
        $data = require resource_path('views/hrd/partials/preview_data.php');
        $validated = $request->validate([
            'keputusan' => ['required', 'in:disetujui,ditolak'],
        ]);

        $message = $validated['keputusan'] === 'ditolak'
            ? $data['messages']['verifikasi_reject']
            : $data['messages']['verifikasi_approve'];

        return redirect()
            ->route('preview.hrd.verifikasi.index')
            ->with('status', $message);
    })->whereNumber('id')->name('verifikasi.decision');

    Route::get('/notifikasi', function () {
        $data = require resource_path('views/hrd/partials/preview_data.php');

        return view('hrd.notifikasi', [
            'notifikasiList' => $data['notifikasi'],
            'jumlahVerifikasiMenunggu' => $data['jumlah_verifikasi_menunggu'],
            'jumlahNotifikasiBelumDibaca' => $data['jumlah_notifikasi_belum_dibaca'],
        ]);
    })->name('notifikasi.index');

    Route::patch('/notifikasi/{id}/read', function (int $id) {
        $data = require resource_path('views/hrd/partials/preview_data.php');

        return redirect()
            ->route('preview.hrd.notifikasi.index')
            ->with('status', $data['messages']['notifikasi_read']);
    })->whereNumber('id')->name('notifikasi.read');

    Route::patch('/notifikasi/read-all', function () {
        $data = require resource_path('views/hrd/partials/preview_data.php');

        return redirect()
            ->route('preview.hrd.notifikasi.index')
            ->with('status', $data['messages']['notifikasi_read_all']);
    })->name('notifikasi.read-all');
});
// =========================================================================
// AKHIR STUB FRONTEND HRD
// =========================================================================
