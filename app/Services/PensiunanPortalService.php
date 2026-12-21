<?php

namespace App\Services;

use App\Models\BerkasPensiunan;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Models\RekapPencairan;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class PensiunanPortalService
{
    private const BULAN_SINGKAT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    private const BULAN_PANJANG = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function resolvePensiunan(User $user): ?Pensiunan
    {
        return Pensiunan::query()
            ->with([
                'user',
                'hrd',
                'gaji',
                'perhitungan.aturan',
                'perhitungan.gaji',
                'perhitungan.keuangan',
                'rekapPencairan.keuangan',
                'rekapPencairan.perhitungan',
                'berkas.verifikator',
            ])
            ->where('id_user', $user->id)
            ->first();
    }

    public function buildDashboardData(User $user): array
    {
        $pensiunan = $this->resolvePensiunan($user);
        $gaji = $pensiunan?->gaji;
        $riwayatPerhitungan = $pensiunan?->perhitungan ?? collect();
        $perhitunganTerbaru = $riwayatPerhitungan->first();
        $rekapPencairan = $pensiunan?->rekapPencairan ?? collect();
        $berkasList = $pensiunan?->berkas ?? collect();
        $ringkasanBerkas = $this->ringkasBerkas($berkasList);

        return [
            'pensiunan' => $pensiunan,
            'gaji' => $gaji,
            'perhitunganTerbaru' => $perhitunganTerbaru,
            'estimasiMasaKerja' => $this->hitungMasaKerja(
                $pensiunan?->tanggal_masuk,
                $pensiunan?->tanggal_pensiunan,
            ),
            'proporsi' => $this->hitungProporsi($perhitunganTerbaru),
            'rekapPencairan' => $rekapPencairan,
            'pencairanTerakhir' => $rekapPencairan->first(),
            'ringkasanPencairan' => $this->ringkasPencairan($rekapPencairan),
            'ringkasanBerkas' => $ringkasanBerkas,
            'jumlahBerkasMenunggu' => $ringkasanBerkas['menunggu'],
        ];
    }

    public function buildPerhitunganData(User $user): array
    {
        $pensiunan = $this->resolvePensiunan($user);
        $gaji = $pensiunan?->gaji;
        $riwayatPerhitungan = $pensiunan?->perhitungan ?? collect();
        $perhitunganTerbaru = $riwayatPerhitungan->first();

        return [
            'pensiunan' => $pensiunan,
            'gaji' => $gaji,
            'perhitunganTerbaru' => $perhitunganTerbaru,
            'riwayatPerhitungan' => $riwayatPerhitungan,
            'estimasiMasaKerja' => $this->hitungMasaKerja(
                $pensiunan?->tanggal_masuk,
                $pensiunan?->tanggal_pensiunan,
            ),
            'proporsi' => $this->hitungProporsi($perhitunganTerbaru),
            'jumlahHistori' => $pensiunan?->rekapPencairan->count() ?? 0,
            'jumlahBerkasMenunggu' => $this->ringkasBerkas($pensiunan?->berkas ?? collect())['menunggu'],
        ];
    }

    public function buildHistoriData(User $user, array $filters = []): array
    {
        $pensiunan = $this->resolvePensiunan($user);
        $semuaPencairan = $pensiunan?->rekapPencairan ?? collect();
        $ringkasan = $this->ringkasPencairan($semuaPencairan);

        $keyword = trim((string) ($filters['q'] ?? ''));
        $status = (string) ($filters['status'] ?? 'all');
        $from = (string) ($filters['from'] ?? '');
        $to = (string) ($filters['to'] ?? '');

        $filtered = $semuaPencairan->filter(function (RekapPencairan $row) use ($keyword, $status, $from, $to): bool {
            if ($keyword !== '') {
                $needle = mb_strtolower($keyword);
                $haystack = mb_strtolower(implode(' ', [
                    $row->periode_bulan,
                    self::formatPeriode($row->periode_bulan),
                    $row->status,
                    $row->keuangan?->nama ?? '',
                ]));

                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($status !== '' && $status !== 'all' && strcasecmp($row->status, $status) !== 0) {
                return false;
            }

            $dateIso = $row->tanggal_disetujui?->format('Y-m-d') ?? '';
            if ($from !== '' && $dateIso < $from) {
                return false;
            }

            if ($to !== '' && $dateIso > $to) {
                return false;
            }

            return true;
        })->values();

        return [
            'pensiunan' => $pensiunan,
            'rekapPencairan' => $filtered,
            'totalSemuaPencairan' => $semuaPencairan->count(),
            'ringkasanPencairan' => $ringkasan,
            'jumlahBerkasMenunggu' => $this->ringkasBerkas($pensiunan?->berkas ?? collect())['menunggu'],
            'filters' => [
                'q' => $keyword,
                'status' => $status !== '' ? $status : 'all',
                'from' => $from,
                'to' => $to,
            ],
        ];
    }

    public function buildProfilData(User $user): array
    {
        $pensiunan = $this->resolvePensiunan($user);

        return [
            'user' => $user,
            'pensiunan' => $pensiunan,
            'gaji' => $pensiunan?->gaji,
            'estimasiMasaKerja' => $this->hitungMasaKerja(
                $pensiunan?->tanggal_masuk,
                $pensiunan?->tanggal_pensiunan,
            ),
            'jumlahHistori' => $pensiunan?->rekapPencairan->count() ?? 0,
            'jumlahBerkasMenunggu' => $this->ringkasBerkas($pensiunan?->berkas ?? collect())['menunggu'],
        ];
    }

    public function buildBerkasData(User $user): array
    {
        $pensiunan = $this->resolvePensiunan($user);
        $berkasList = $pensiunan?->berkas ?? collect();
        $ringkasanBerkas = $this->ringkasBerkas($berkasList);
        $checklist = $this->buildBerkasChecklist($berkasList);

        return [
            'user' => $user,
            'pensiunan' => $pensiunan,
            'berkasList' => $berkasList,
            'checklist' => $checklist,
            'ringkasanBerkas' => $ringkasanBerkas,
            'jenisOptions' => BerkasPensiunan::JENIS_OPTIONS,
            'jumlahHistori' => $pensiunan?->rekapPencairan->count() ?? 0,
            'jumlahBerkasMenunggu' => $ringkasanBerkas['menunggu'],
        ];
    }

    public function findOwnedBerkas(User $user, int $idBerkas): BerkasPensiunan
    {
        $pensiunan = $this->resolvePensiunan($user);
        $berkas = BerkasPensiunan::query()->findOrFail($idBerkas);

        abort_if(
            ! $pensiunan || $berkas->nip !== $pensiunan->nip,
            403,
            'Anda tidak memiliki akses ke berkas ini.',
        );

        return $berkas;
    }

    /**
     * @return array<int, array{jenis_berkas: string, berkas: ?BerkasPensiunan, status: string, bisa_upload: bool}>
     */
    public function buildBerkasChecklist(Collection $berkasList): array
    {
        $checklist = [];

        foreach (BerkasPensiunan::JENIS_OPTIONS as $jenis) {
            /** @var BerkasPensiunan|null $latest */
            $latest = $berkasList->firstWhere('jenis_berkas', $jenis);
            $status = $latest?->status ?? 'Belum Diunggah';
            $bisaUpload = ! $latest || $latest->isDitolak();

            $checklist[] = [
                'jenis_berkas' => $jenis,
                'berkas' => $latest,
                'status' => $status,
                'bisa_upload' => $bisaUpload,
            ];
        }

        return $checklist;
    }

    /**
     * @return array{total: int, menunggu: int, disetujui: int, ditolak: int, terunggah_unik: int, wajib_total: int}
     */
    public function ringkasBerkas(Collection $berkasList): array
    {
        $menunggu = $berkasList->filter(fn (BerkasPensiunan $b): bool => $b->isMenunggu())->count();
        $disetujui = $berkasList->filter(fn (BerkasPensiunan $b): bool => $b->isDisetujui())->count();
        $ditolak = $berkasList->filter(fn (BerkasPensiunan $b): bool => $b->isDitolak())->count();

        $terunggahUnik = collect(BerkasPensiunan::JENIS_OPTIONS)
            ->filter(function (string $jenis) use ($berkasList): bool {
                /** @var BerkasPensiunan|null $latest */
                $latest = $berkasList->firstWhere('jenis_berkas', $jenis);

                return $latest !== null && ! $latest->isDitolak();
            })
            ->count();

        return [
            'total' => $berkasList->count(),
            'menunggu' => $menunggu,
            'disetujui' => $disetujui,
            'ditolak' => $ditolak,
            'terunggah_unik' => $terunggahUnik,
            'wajib_total' => count(BerkasPensiunan::JENIS_OPTIONS),
        ];
    }

    public function findOwnedHistori(User $user, int $idPencairan): array
    {
        $pensiunan = $this->resolvePensiunan($user);

        $pencairan = RekapPencairan::query()
            ->with([
                'pensiunan',
                'perhitungan.aturan',
                'perhitungan.gaji',
                'keuangan',
            ])
            ->findOrFail($idPencairan);

        abort_if(
            ! $pensiunan || $pencairan->nip !== $pensiunan->nip,
            403,
            'Anda tidak memiliki akses ke data rekap pencairan ini.',
        );

        return [
            'pensiunan' => $pensiunan,
            'pencairan' => $pencairan,
            'jumlahHistori' => $pensiunan->rekapPencairan->count(),
            'jumlahBerkasMenunggu' => $this->ringkasBerkas($pensiunan->berkas)['menunggu'],
        ];
    }

    /**
     * Hitung masa kerja aktual dan pembulatan tahun sesuai aturan PRD 7.1:
     * sisa 0-5 bulan dibulatkan ke bawah, sisa 6-11 bulan dibulatkan ke atas.
     */
    public function hitungMasaKerja(?CarbonInterface $tanggalMasuk, ?CarbonInterface $tanggalPensiun): ?array
    {
        if (! $tanggalMasuk || ! $tanggalPensiun || $tanggalPensiun->lt($tanggalMasuk)) {
            return null;
        }

        $diff = $tanggalMasuk->diff($tanggalPensiun);
        $totalBulan = ($diff->y * 12) + $diff->m;
        $tahunAktual = intdiv($totalBulan, 12);
        $sisaBulan = $totalBulan % 12;
        $tahunBulat = $sisaBulan >= 6 ? $tahunAktual + 1 : $tahunAktual;

        return [
            'total_bulan' => $totalBulan,
            'tahun_aktual' => $tahunAktual,
            'sisa_bulan' => $sisaBulan,
            'tahun_bulat' => $tahunBulat,
            'bulan_aturan' => $tahunBulat * 12,
        ];
    }

    public function hitungProporsi(?PerhitunganPensiun $perhitungan): array
    {
        if (! $perhitungan || (float) $perhitungan->total <= 0) {
            return ['up_persen' => 0.0, 'upmk_persen' => 0.0];
        }

        $total = (float) $perhitungan->total;
        $upPersen = round(((float) $perhitungan->up / $total) * 100, 1);
        $upmkPersen = round(100 - $upPersen, 1);

        return [
            'up_persen' => $upPersen,
            'upmk_persen' => max(0.0, $upmkPersen),
        ];
    }

    public function ringkasPencairan(Collection $rekap): array
    {
        $diekspor = $rekap->where('status', RekapPencairan::STATUS_DIEKSPOR);
        $disetujui = $rekap->where('status', RekapPencairan::STATUS_DISETUJUI);

        return [
            'total_diekspor' => (float) $diekspor->sum(fn (RekapPencairan $row) => (float) $row->jumlah),
            'total_disetujui' => (float) $disetujui->sum(fn (RekapPencairan $row) => (float) $row->jumlah),
            'total_diajukan' => (float) $rekap->sum(fn (RekapPencairan $row) => (float) $row->jumlah),
            'count_diekspor' => $diekspor->count(),
            'count_disetujui' => $disetujui->count(),
            'count_total' => $rekap->count(),
        ];
    }

    public static function formatRupiah(float|int|string|null $nominal): string
    {
        if ($nominal === null || $nominal === '') {
            return 'Rp 0';
        }

        return 'Rp '.number_format((float) $nominal, 0, ',', '.');
    }

    public static function formatTanggal(?CarbonInterface $date, bool $panjang = false): string
    {
        if (! $date) {
            return '-';
        }

        $bulanMap = $panjang ? self::BULAN_PANJANG : self::BULAN_SINGKAT;
        $bulan = $bulanMap[(int) $date->format('n')] ?? $date->format('M');

        return $date->format('d').' '.$bulan.' '.$date->format('Y');
    }

    public static function formatPeriode(?string $periodeBulan): string
    {
        if (! $periodeBulan || ! preg_match('/^(\d{4})-(\d{2})$/', $periodeBulan, $matches)) {
            return $periodeBulan ?: '-';
        }

        $bulan = self::BULAN_PANJANG[(int) $matches[2]] ?? $matches[2];

        return $bulan.' '.$matches[1];
    }
}
