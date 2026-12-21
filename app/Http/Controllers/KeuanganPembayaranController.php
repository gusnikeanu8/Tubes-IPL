<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranRequest;
use App\Models\PerhitunganPensiun;
use App\Models\RekapPencairan;
use App\Services\XlsxExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KeuanganPembayaranController extends Controller
{
    public function __construct(
        private readonly XlsxExportService $xlsxExportService,
    ) {}

    /**
     * Menampilkan formulir persetujuan daftar pencairan berdasarkan hasil perhitungan di database.
     */
    public function create(): View
    {
        $kandidatModels = PerhitunganPensiun::query()
            ->with(['pensiunan', 'gaji'])
            ->whereDoesntHave('rekapPencairan')
            ->orderBy('id_perhitungan')
            ->get();

        $kandidatPembayaran = [];

        foreach ($kandidatModels as $perhitungan) {
            $kandidatPembayaran[] = $this->formatKandidatPembayaran($perhitungan);
        }

        return view('keuangan.buat-pembayaran', [
            'kandidatPembayaran' => $kandidatPembayaran,
            'formAction' => $this->resolveStoreAction(),
        ]);
    }

    /**
     * Menyimpan persetujuan pencairan ke tabel rekap_pencairan dengan status otomatis Disetujui.
     */
    public function store(StorePembayaranRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $rekap = DB::transaction(function () use ($request, $validated): RekapPencairan {
            $sudahAda = RekapPencairan::query()
                ->where('id_perhitungan', (int) $validated['id_perhitungan'])
                ->lockForUpdate()
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'id_perhitungan' => 'Hasil perhitungan ini sudah disetujui dan masuk daftar rekap pencairan.',
                ]);
            }

            return RekapPencairan::query()->create([
                'nip' => $validated['nip'],
                'id_perhitungan' => (int) $validated['id_perhitungan'],
                'periode_bulan' => $validated['periode_bulan'],
                'tanggal_disetujui' => $validated['tanggal_disetujui'],
                'jumlah' => round((float) $validated['jumlah'], 2),
                'status' => RekapPencairan::STATUS_DISETUJUI,
                'id_keuangan' => $request->user()->id,
            ]);
        });

        $message = "Pencairan periode {$rekap->periode_bulan} untuk NIP {$rekap->nip} berhasil disetujui.";

        if (Route::has('keuangan.pembayaran.show')) {
            return redirect()
                ->route('keuangan.pembayaran.show', $rekap->id_pencairan)
                ->with('status', $message);
        }

        return redirect()
            ->route('keuangan.pembayaran.create')
            ->with('status', $message);
    }

    /**
     * Memperbarui status rekap pencairan (Disetujui -> Diekspor ke Pusat).
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $rekap = RekapPencairan::query()->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(RekapPencairan::STATUSES)],
        ], [
            'status.required' => 'Status pencairan wajib dipilih.',
            'status.in' => 'Status pencairan harus berupa Disetujui atau Diekspor ke Pusat.',
        ]);

        $nextStatus = $validated['status'];

        if (
            $rekap->status === RekapPencairan::STATUS_DIEKSPOR
            && $nextStatus !== RekapPencairan::STATUS_DIEKSPOR
        ) {
            return back()->withErrors([
                'status' => 'Status pencairan yang sudah Diekspor ke Pusat tidak dapat dikembalikan.',
            ]);
        }

        $rekap->update([
            'status' => $nextStatus,
            'tanggal_ekspor' => $nextStatus === RekapPencairan::STATUS_DIEKSPOR ? now() : null,
        ]);

        $message = "Status rekap pencairan #{$rekap->id_pencairan} berhasil diperbarui menjadi {$nextStatus}.";

        if (Route::has('keuangan.pembayaran.show')) {
            return redirect()
                ->route('keuangan.pembayaran.show', $rekap->id_pencairan)
                ->with('status', $message);
        }

        return back()->with('status', $message);
    }

    /**
     * Mengekspor rekap pencairan ke file Excel (.xlsx) murni dan menandai data yang diekspor.
     */
    public function exportXlsx(Request $request): Response
    {
        $periode = trim((string) $request->query('periode', 'all'));
        $status = trim((string) $request->query('status', 'all'));

        $query = RekapPencairan::query()
            ->with(['pensiunan', 'perhitungan', 'keuangan'])
            ->orderByDesc('periode_bulan')
            ->orderBy('nip');

        if ($periode !== '' && $periode !== 'all') {
            $query->where('periode_bulan', $periode);
        }

        if ($status !== '' && $status !== 'all') {
            $query->whereRaw('LOWER(status) = ?', [mb_strtolower($status)]);
        }

        $items = $query->get();

        DB::transaction(function () use ($items): void {
            $idsToMark = $items
                ->where('status', RekapPencairan::STATUS_DISETUJUI)
                ->pluck('id_pencairan')
                ->all();

            if ($idsToMark !== []) {
                RekapPencairan::query()
                    ->whereIn('id_pencairan', $idsToMark)
                    ->update([
                        'status' => RekapPencairan::STATUS_DIEKSPOR,
                        'tanggal_ekspor' => now(),
                    ]);
            }
        });

        $rows = [];
        $totalUp = 0.0;
        $totalUpmk = 0.0;
        $totalJumlah = 0.0;

        foreach ($items as $idx => $item) {
            $up = (float) ($item->perhitungan?->up ?? 0);
            $upmk = (float) ($item->perhitungan?->upmk ?? 0);
            $jumlah = (float) $item->jumlah;

            $rows[] = [
                $idx + 1,
                $item->periode_bulan,
                $item->nip,
                $item->pensiunan?->nama ?? '-',
                $item->pensiunan?->golongan ?? '-',
                $item->pensiunan?->nama_bank ?? '-',
                $item->pensiunan?->nomor_rekening ?? '-',
                $item->pensiunan?->nama_pemilik_rekening ?? ($item->pensiunan?->nama ?? '-'),
                $up,
                $upmk,
                $jumlah,
                $item->tanggal_disetujui?->format('Y-m-d') ?? '-',
                RekapPencairan::STATUS_DIEKSPOR,
                $item->keuangan?->nama ?? '-',
            ];

            $totalUp += $up;
            $totalUpmk += $upmk;
            $totalJumlah += $jumlah;
        }

        $periodeSuffix = ($periode !== '' && $periode !== 'all') ? $periode : 'semua-periode';
        $subtitle = 'Periode: '.(($periode !== '' && $periode !== 'all') ? $periode : 'Semua Periode')
            .' | Diekspor: '.now()->format('d/m/Y H:i')
            .' | Dasar Eksekusi Transfer Kantor Pusat (PT Jasa Marga (Persero) Tbk)';

        $binary = $this->xlsxExportService->generateWorkbook(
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
                'TOTAL REKAP ('.$items->count().' Pensiunan)',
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
    }

    /**
     * Memetakan model perhitungan + relasi pensiunan ke struktur kandidat formulir persetujuan pencairan.
     *
     * @return array{
     *     id_perhitungan: int,
     *     nip: string,
     *     nama: string,
     *     golongan: string,
     *     jabatan: string,
     *     nama_bank: string,
     *     nomor_rekening: string,
     *     nama_pemilik_rekening: string,
     *     up: float,
     *     upmk: float,
     *     total: float
     * }
     */
    private function formatKandidatPembayaran(PerhitunganPensiun $perhitungan): array
    {
        $pensiunan = $perhitungan->pensiunan;
        $gaji = $perhitungan->gaji;

        return [
            'id_perhitungan' => (int) $perhitungan->id_perhitungan,
            'nip' => (string) $perhitungan->nip,
            'nama' => (string) ($pensiunan?->nama ?? '-'),
            'golongan' => (string) ($pensiunan?->golongan ?? '-'),
            'jabatan' => (string) ($gaji?->jabatan ?? '-'),
            'nama_bank' => (string) ($pensiunan?->nama_bank ?? '-'),
            'nomor_rekening' => (string) ($pensiunan?->nomor_rekening ?? '-'),
            'nama_pemilik_rekening' => (string) ($pensiunan?->nama_pemilik_rekening ?? '-'),
            'up' => (float) $perhitungan->up,
            'upmk' => (float) $perhitungan->upmk,
            'total' => (float) $perhitungan->total,
        ];
    }

    private function resolveStoreAction(): string
    {
        if (Route::has('keuangan.pembayaran.store')) {
            return route('keuangan.pembayaran.store');
        }

        if (Route::has('preview.keuangan.pembayaran.store')) {
            return route('preview.keuangan.pembayaran.store');
        }

        return '#';
    }
}
