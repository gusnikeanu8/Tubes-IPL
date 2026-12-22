<?php

namespace App\Http\Controllers;

use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Models\RekapPencairan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class KeuanganDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Divisi Keuangan Cabang dengan metrik agregasi nyata dari database.
     */
    public function index(Request $request): View
    {
        $pensiunanList = Pensiunan::query()
            ->with(['gaji', 'perhitunganTerbaru', 'rekapPencairan'])
            ->orderBy('nip')
            ->get();

        $rekapModels = RekapPencairan::query()
            ->with(['pensiunan', 'perhitungan.gaji', 'keuangan'])
            ->orderByDesc('periode_bulan')
            ->orderByDesc('tanggal_disetujui')
            ->orderByDesc('id_pencairan')
            ->get();

        $rekapList = $rekapModels
            ->map(static fn (RekapPencairan $rekap): array => KeuanganPembayaranController::formatRekapItem($rekap))
            ->values()
            ->all();

        $perhitunganTerbaruList = $pensiunanList
            ->map(static fn (Pensiunan $p): ?PerhitunganPensiun => $p->perhitunganTerbaru)
            ->filter();

        $totalTerhitung = (float) $perhitunganTerbaruList->sum('total');
        $totalUpTerhitung = (float) $perhitunganTerbaruList->sum('up');
        $totalUpmkTerhitung = (float) $perhitunganTerbaruList->sum('upmk');

        $dieksporModels = $rekapModels->where('status', RekapPencairan::STATUS_DIEKSPOR);
        $disetujuiModels = $rekapModels->where('status', RekapPencairan::STATUS_DISETUJUI);

        $totalDiekspor = (float) $dieksporModels->sum('jumlah');
        $totalDisetujui = (float) $disetujuiModels->sum('jumlah');
        $totalMasukRekap = $totalDiekspor + $totalDisetujui;
        $totalBelumDisetujui = max(0.0, $totalTerhitung - $totalMasukRekap);
        $totalMenunggu = max(0.0, $totalTerhitung - $totalDiekspor);

        $dieksporCount = $dieksporModels->count();
        $disetujuiCount = $disetujuiModels->count();
        $belumDiajukanCount = PerhitunganPensiun::query()
            ->whereDoesntHave('rekapPencairan')
            ->count();

        $realisasiPersen = $totalTerhitung > 0
            ? (int) round(($totalDiekspor / $totalTerhitung) * 100)
            : 0;

        $summary = [
            'total_diekspor_fmt' => $this->formatRupiah($totalDiekspor),
            'total_terhitung_fmt' => $this->formatRupiah($totalTerhitung),
            'total_terhitung_short' => $this->formatRupiahSingkat($totalTerhitung),
            'total_menunggu_fmt' => $this->formatRupiah($totalMenunggu),
            'total_pensiunan' => $pensiunanList->count(),
            'diekspor_count' => $dieksporCount,
            'disetujui_count' => $disetujuiCount,
            'belum_diajukan_count' => $belumDiajukanCount,
            'realisasi_persen' => min(100, max(0, $realisasiPersen)),
        ];

        $donutBase = max($totalTerhitung, $totalMasukRekap);
        $pct = static fn (float $value): float => $donutBase > 0 ? round(($value / $donutBase) * 100, 1) : 0.0;

        $donutItems = [
            [
                'key' => 'diekspor',
                'label' => 'Diekspor ke Pusat',
                'amount_short' => $this->formatRupiahSingkat($totalDiekspor),
                'percent' => $pct($totalDiekspor),
                'color' => 'var(--color-success)',
            ],
            [
                'key' => 'belum',
                'label' => 'Belum Disetujui',
                'amount_short' => $this->formatRupiahSingkat($totalBelumDisetujui),
                'percent' => $pct($totalBelumDisetujui),
                'color' => 'var(--color-ocean-blue)',
            ],
            [
                'key' => 'disetujui',
                'label' => 'Siap Diekspor (Disetujui)',
                'amount_short' => $this->formatRupiahSingkat($totalDisetujui),
                'percent' => $pct($totalDisetujui),
                'color' => 'var(--color-golden-amber)',
            ],
        ];

        [$trendPoints, $trendGridLabels] = $this->buildTrendData($rekapModels);

        $totalUpRekap = (float) $rekapModels->sum(static fn (RekapPencairan $r): float => (float) ($r->perhitungan?->up ?? 0));
        $totalUpmkRekap = (float) $rekapModels->sum(static fn (RekapPencairan $r): float => (float) ($r->perhitungan?->upmk ?? 0));

        $budgetCards = [
            [
                'title' => 'Uang Pesangon (UP)',
                'caption' => $this->formatRupiahSingkat($totalUpRekap).' / '.$this->formatRupiahSingkat($totalUpTerhitung),
                'percent' => $totalUpTerhitung > 0 ? min(100, (int) round(($totalUpRekap / $totalUpTerhitung) * 100)) : 0,
                'icon' => 'wallet',
                'color' => 'var(--color-ocean-blue)',
            ],
            [
                'title' => 'UPMK Masa Kerja',
                'caption' => $this->formatRupiahSingkat($totalUpmkRekap).' / '.$this->formatRupiahSingkat($totalUpmkTerhitung),
                'percent' => $totalUpmkTerhitung > 0 ? min(100, (int) round(($totalUpmkRekap / $totalUpmkTerhitung) * 100)) : 0,
                'icon' => 'calculator',
                'color' => 'var(--color-midnight-navy)',
            ],
            $this->buildGolonganCard($pensiunanList, 'IV', 'Pensiunan Gol. IV', 'users', 'var(--color-success)'),
            $this->buildGolonganCard($pensiunanList, 'III', 'Pensiunan Gol. III', 'users', 'var(--color-golden-amber)'),
            $this->buildGolonganCard($pensiunanList, 'II', 'Pensiunan Gol. II', 'clock', 'var(--color-ocean-blue)'),
        ];

        return view('keuangan.dashboard', [
            'namaPetugas' => $request->user()?->nama ?? 'Petugas Keuangan',
            'rekapList' => $rekapList,
            'summary' => $summary,
            'donutItems' => $donutItems,
            'trendGridLabels' => $trendGridLabels,
            'trendPoints' => $trendPoints,
            'budgetCards' => $budgetCards,
            'recentApprovals' => array_slice($rekapList, 0, 5),
        ]);
    }

    /**
     * Menampilkan daftar referensi Pensiunan, Gaji Pensiun, dan Rekening (read-only).
     */
    public function rekening(Request $request): View
    {
        $pensiunanGaji = Pensiunan::query()
            ->with('gaji')
            ->orderBy('nip')
            ->get()
            ->map(function (Pensiunan $pensiunan): array {
                $gaji = $pensiunan->gaji;

                return [
                    'nip' => (string) $pensiunan->nip,
                    'nama' => (string) $pensiunan->nama,
                    'golongan' => (string) ($pensiunan->golongan ?? '-'),
                    'tanggal_masuk' => $pensiunan->tanggal_masuk?->format('Y-m-d') ?? '-',
                    'tanggal_pensiunan' => $pensiunan->tanggal_pensiunan?->format('Y-m-d') ?? '-',
                    'status' => (string) ($pensiunan->status ?? 'Aktif'),
                    'jabatan' => (string) ($gaji?->jabatan ?? '-'),
                    'pokok_fmt' => $this->formatRupiah((float) ($gaji?->pokok ?? 0)),
                    'tunjangan_fmt' => $this->formatRupiah((float) ($gaji?->tunjangan ?? 0)),
                    'total_fmt' => $this->formatRupiah((float) ($gaji?->total ?? 0)),
                    'nama_bank' => (string) ($pensiunan->nama_bank ?? '-'),
                    'nomor_rekening' => (string) ($pensiunan->nomor_rekening ?? '-'),
                    'nama_pemilik_rekening' => (string) ($pensiunan->nama_pemilik_rekening ?? $pensiunan->nama),
                ];
            })
            ->values()
            ->all();

        return view('keuangan.rekening', [
            'namaPetugas' => $request->user()?->nama ?? 'Petugas Keuangan',
            'pensiunanGaji' => $pensiunanGaji,
        ]);
    }

    /**
     * @param  Collection<int, RekapPencairan>  $rekapModels
     * @return array{0: array<int, array{label: string, amount: float, formatted: string}>, 1: array<int, string>}
     */
    private function buildTrendData(Collection $rekapModels): array
    {
        $grouped = $rekapModels
            ->groupBy('periode_bulan')
            ->sortKeys();

        $trendPoints = [];
        $cumulative = 0.0;

        foreach ($grouped as $periode => $items) {
            $cumulative += (float) $items->sum('jumlah');
            $trendPoints[] = [
                'label' => $this->formatBulanPendek((string) $periode),
                'amount' => $cumulative,
                'formatted' => $this->formatRupiahSingkat($cumulative),
            ];
        }

        if (count($trendPoints) > 6) {
            $trendPoints = array_slice($trendPoints, -6);
        }

        if ($trendPoints === []) {
            $trendPoints = [
                ['label' => now()->locale('id')->translatedFormat('M'), 'amount' => 0.0, 'formatted' => 'Rp 0'],
            ];
        }

        $maxAmount = max(array_column($trendPoints, 'amount'));
        $gridBase = $maxAmount > 0 ? $maxAmount : 1000000000.0;

        $trendGridLabels = [
            $this->formatRupiahSingkat($gridBase),
            $this->formatRupiahSingkat($gridBase * 0.75),
            $this->formatRupiahSingkat($gridBase * 0.5),
            $this->formatRupiahSingkat($gridBase * 0.25),
            'Rp 0',
        ];

        return [$trendPoints, $trendGridLabels];
    }

    /**
     * @param  Collection<int, Pensiunan>  $pensiunanList
     * @return array{title: string, caption: string, percent: int, icon: string, color: string}
     */
    private function buildGolonganCard(
        Collection $pensiunanList,
        string $prefix,
        string $title,
        string $icon,
        string $color,
    ): array {
        $inGroup = $pensiunanList->filter(
            static fn (Pensiunan $p): bool => str_starts_with(strtoupper(trim((string) $p->golongan)), $prefix.'/')
                || strtoupper(trim((string) $p->golongan)) === $prefix
        );

        $totalInGroup = $inGroup->count();
        $masukRekap = $inGroup->filter(static fn (Pensiunan $p): bool => $p->rekapPencairan->isNotEmpty())->count();
        $percent = $totalInGroup > 0 ? (int) round(($masukRekap / $totalInGroup) * 100) : 0;

        return [
            'title' => $title,
            'caption' => "{$masukRekap} dari {$totalInGroup} masuk rekap",
            'percent' => min(100, max(0, $percent)),
            'icon' => $icon,
            'color' => $color,
        ];
    }

    private function formatBulanPendek(string $periode): string
    {
        $bulanMap = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
        ];

        if (preg_match('/^(\d{4})-(\d{2})$/', $periode, $matches) === 1) {
            return $bulanMap[$matches[2]] ?? $periode;
        }

        try {
            return Carbon::parse($periode)->format('M');
        } catch (\Throwable) {
            return $periode;
        }
    }

    private function formatRupiah(float $nominal): string
    {
        return 'Rp '.number_format($nominal, 0, ',', '.');
    }

    private function formatRupiahSingkat(float $nominal): string
    {
        if ($nominal >= 1_000_000_000) {
            return 'Rp '.number_format($nominal / 1_000_000_000, 2, ',', '.').' M';
        }

        if ($nominal >= 1_000_000) {
            return 'Rp '.number_format($nominal / 1_000_000, 0, ',', '.').' Jt';
        }

        return $this->formatRupiah($nominal);
    }
}
