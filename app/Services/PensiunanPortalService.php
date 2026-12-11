<?php

namespace App\Services;

use App\Models\HistoriPembayaran;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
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
                'historiPembayaran.keuangan',
                'historiPembayaran.perhitungan',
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
        $historiPembayaran = $pensiunan?->historiPembayaran ?? collect();

        return [
            'pensiunan' => $pensiunan,
            'gaji' => $gaji,
            'perhitunganTerbaru' => $perhitunganTerbaru,
            'estimasiMasaKerja' => $this->hitungMasaKerja(
                $pensiunan?->tanggal_masuk,
                $pensiunan?->tanggal_pensiunan,
            ),
            'proporsi' => $this->hitungProporsi($perhitunganTerbaru),
            'historiPembayaran' => $historiPembayaran,
            'pembayaranTerakhir' => $historiPembayaran->first(),
            'ringkasanPembayaran' => $this->ringkasPembayaran($historiPembayaran),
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
            'jumlahHistori' => $pensiunan?->historiPembayaran->count() ?? 0,
        ];
    }

    public function buildHistoriData(User $user, array $filters = []): array
    {
        $pensiunan = $this->resolvePensiunan($user);
        $semuaHistori = $pensiunan?->historiPembayaran ?? collect();
        $ringkasan = $this->ringkasPembayaran($semuaHistori);

        $keyword = trim((string) ($filters['q'] ?? ''));
        $status = (string) ($filters['status'] ?? 'all');
        $from = (string) ($filters['from'] ?? '');
        $to = (string) ($filters['to'] ?? '');

        $filtered = $semuaHistori->filter(function (HistoriPembayaran $row) use ($keyword, $status, $from, $to): bool {
            if ($keyword !== '') {
                $needle = mb_strtolower($keyword);
                $haystack = mb_strtolower(implode(' ', [
                    $row->no_referensi,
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

            $dateIso = $row->tanggal?->format('Y-m-d') ?? '';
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
            'historiPembayaran' => $filtered,
            'totalSemuaHistori' => $semuaHistori->count(),
            'ringkasanPembayaran' => $ringkasan,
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
            'jumlahHistori' => $pensiunan?->historiPembayaran->count() ?? 0,
        ];
    }

    public function findOwnedHistori(User $user, int $idPembayaran): array
    {
        $pensiunan = $this->resolvePensiunan($user);

        $pembayaran = HistoriPembayaran::query()
            ->with([
                'pensiunan',
                'perhitungan.aturan',
                'perhitungan.gaji',
                'keuangan',
            ])
            ->findOrFail($idPembayaran);

        abort_if(
            ! $pensiunan || $pembayaran->nip !== $pensiunan->nip,
            403,
            'Anda tidak memiliki akses ke histori pembayaran ini.',
        );

        return [
            'pensiunan' => $pensiunan,
            'pembayaran' => $pembayaran,
            'jumlahHistori' => $pensiunan->historiPembayaran->count(),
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

    public function ringkasPembayaran(Collection $histori): array
    {
        $berhasil = $histori->where('status', HistoriPembayaran::STATUS_BERHASIL);
        $diproses = $histori->where('status', HistoriPembayaran::STATUS_DIPROSES);
        $gagal = $histori->where('status', HistoriPembayaran::STATUS_GAGAL);

        return [
            'total_berhasil' => (float) $berhasil->sum(fn (HistoriPembayaran $row) => (float) $row->jumlah),
            'total_diproses' => (float) $diproses->sum(fn (HistoriPembayaran $row) => (float) $row->jumlah),
            'total_gagal' => (float) $gagal->sum(fn (HistoriPembayaran $row) => (float) $row->jumlah),
            'count_berhasil' => $berhasil->count(),
            'count_diproses' => $diproses->count(),
            'count_gagal' => $gagal->count(),
            'count_total' => $histori->count(),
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
}
