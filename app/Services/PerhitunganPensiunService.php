<?php

namespace App\Services;

use App\Models\AturanPerhitungan;
use App\Models\Pensiunan;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use DateTimeInterface;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

class PerhitunganPensiunService
{
    /**
     * Mengambil data pensiunan beserta relasi gaji berdasarkan NIP.
     *
     * @throws ValidationException
     */
    public function ambilPensiunanDenganGaji(string $nip): Pensiunan
    {
        $nip = trim($nip);

        if ($nip === '') {
            throw ValidationException::withMessages([
                'nip' => 'Data pensiunan dengan NIP tersebut tidak ditemukan.',
            ]);
        }

        // Mengambil data pensiunan beserta relasi gaji menggunakan relasi model yang tersedia.
        $pensiunan = Pensiunan::query()
            ->with('gaji')
            ->where('nip', $nip)
            ->first();

        if (! $pensiunan) {
            throw ValidationException::withMessages([
                'nip' => 'Data pensiunan dengan NIP tersebut tidak ditemukan.',
            ]);
        }

        if (! $pensiunan->gaji) {
            throw ValidationException::withMessages([
                'nip' => 'Data gaji pensiun untuk pensiunan ini belum tersedia.',
            ]);
        }

        return $pensiunan;
    }

    /**
     * Memvalidasi tanggal masuk dan tanggal pensiunan lalu menormalkannya secara konsisten.
     *
     * @return array{tanggal_masuk: CarbonImmutable, tanggal_pensiunan: CarbonImmutable}
     *
     * @throws ValidationException
     */
    public function validasiTanggalPensiunan(Pensiunan $pensiunan): array
    {
        $tanggalMasukRaw = $this->ambilNilaiTanggal($pensiunan, 'tanggal_masuk');
        $tanggalPensiunRaw = $this->ambilNilaiTanggal($pensiunan, 'tanggal_pensiunan');

        $validated = Validator::make(
            [
                'tanggal_masuk' => $tanggalMasukRaw,
                'tanggal_pensiunan' => $tanggalPensiunRaw,
            ],
            [
                'tanggal_masuk' => ['required', 'date_format:Y-m-d'],
                'tanggal_pensiunan' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_masuk'],
            ],
            [
                'tanggal_masuk.required' => 'Tanggal masuk pensiunan tidak boleh kosong.',
                'tanggal_masuk.date_format' => 'Tanggal masuk pensiunan harus berformat tanggal yang valid (YYYY-MM-DD).',
                'tanggal_pensiunan.required' => 'Tanggal pensiunan tidak boleh kosong.',
                'tanggal_pensiunan.date_format' => 'Tanggal pensiunan harus berformat tanggal yang valid (YYYY-MM-DD).',
                'tanggal_pensiunan.after_or_equal' => 'Tanggal pensiunan harus sama dengan atau setelah tanggal masuk.',
            ],
        )->validate();

        return [
            'tanggal_masuk' => CarbonImmutable::createFromFormat('Y-m-d', $validated['tanggal_masuk'])->startOfDay(),
            'tanggal_pensiunan' => CarbonImmutable::createFromFormat('Y-m-d', $validated['tanggal_pensiunan'])->startOfDay(),
        ];
    }

    /**
     * Menghitung masa kerja aktual (bulan) dan masa kerja bulat (tahun) sesuai aturan PRD 7.1.
     *
     * @return array{
     *     tanggal_masuk: CarbonImmutable,
     *     tanggal_pensiunan: CarbonImmutable,
     *     masa_kerja: int,
     *     tahun_aktual: int,
     *     sisa_bulan: int,
     *     masa_kerja_bulat: int
     * }
     *
     * @throws ValidationException
     */
    public function hitungMasaKerja(Pensiunan $pensiunan): array
    {
        $tanggal = $this->validasiTanggalPensiunan($pensiunan);
        $tanggalMasuk = $tanggal['tanggal_masuk'];
        $tanggalPensiun = $tanggal['tanggal_pensiunan'];

        // Konsisten dengan PensiunanPortalService::hitungMasaKerja():
        // sisa 0-5 bulan dibulatkan ke bawah, sisa 6-11 bulan dibulatkan ke atas.
        $diff = $tanggalMasuk->diff($tanggalPensiun);
        $masaKerja = ($diff->y * 12) + $diff->m;
        $tahunAktual = intdiv($masaKerja, 12);
        $sisaBulan = $masaKerja % 12;
        $masaKerjaBulat = $sisaBulan >= 6 ? $tahunAktual + 1 : $tahunAktual;

        return [
            'tanggal_masuk' => $tanggalMasuk,
            'tanggal_pensiunan' => $tanggalPensiun,
            'masa_kerja' => $masaKerja,
            'tahun_aktual' => $tahunAktual,
            'sisa_bulan' => $sisaBulan,
            'masa_kerja_bulat' => $masaKerjaBulat,
        ];
    }

    /**
     * Mengonversi masa kerja bulat (tahun) menjadi satuan bulan untuk kebutuhan pencarian aturan.
     *
     * @return array{
     *     tanggal_masuk: CarbonImmutable,
     *     tanggal_pensiunan: CarbonImmutable,
     *     masa_kerja: int,
     *     tahun_aktual: int,
     *     sisa_bulan: int,
     *     masa_kerja_bulat: int,
     *     masa_kerja_bulat_bulan: int
     * }
     *
     * @throws ValidationException
     */
    public function konversiMasaKerjaKeBulan(Pensiunan $pensiunan): array
    {
        $hasilMasaKerja = $this->hitungMasaKerja($pensiunan);
        $masaKerjaBulatBulan = (int) ($hasilMasaKerja['masa_kerja_bulat'] * 12);

        return [
            ...$hasilMasaKerja,
            'masa_kerja_bulat_bulan' => $masaKerjaBulatBulan,
        ];
    }

    /**
     * Mencari aturan perhitungan yang sesuai berdasarkan masa kerja bulat (bulan) dan tanggal perhitungan.
     *
     * @throws ValidationException
     */
    public function cariAturanPerhitungan(
        Pensiunan $pensiunan,
        CarbonInterface|DateTimeInterface|string|null $tanggalPerhitungan = null,
    ): AturanPerhitungan {
        $hasilKonversi = $this->konversiMasaKerjaKeBulan($pensiunan);
        $masaKerjaBulatBulan = $hasilKonversi['masa_kerja_bulat_bulan'];
        $tanggalHitungString = $this->normalisasiTanggalPerhitungan($tanggalPerhitungan)
            ->format('Y-m-d');

        $aturan = AturanPerhitungan::query()
            ->where('min_bulan', '<=', $masaKerjaBulatBulan)
            ->where(function ($query) use ($masaKerjaBulatBulan): void {
                $query->whereNull('max_bulan')
                    ->orWhere('max_bulan', '>', $masaKerjaBulatBulan);
            })
            ->whereDate('mulai', '<=', $tanggalHitungString)
            ->where(function ($query) use ($tanggalHitungString): void {
                $query->whereNull('sampai')
                    ->orWhereDate('sampai', '>=', $tanggalHitungString);
            })
            ->orderByDesc('mulai')
            ->orderBy('min_bulan')
            ->first();

        if (! $aturan) {
            throw ValidationException::withMessages([
                'aturan' => "Aturan perhitungan untuk masa kerja {$masaKerjaBulatBulan} bulan pada tanggal {$tanggalHitungString} tidak ditemukan atau di luar masa berlaku.",
            ]);
        }

        return $aturan;
    }

    /**
     * Menghitung nominal UP, UPMK, dan total dana pensiun di sisi server berdasarkan data database.
     *
     * @return array{
     *     nip: string,
     *     id_gaji: int,
     *     id_aturan: int,
     *     tanggal: string,
     *     masa_kerja: int,
     *     masa_kerja_bulat: int,
     *     masa_kerja_bulat_bulan: int,
     *     total_upah: float,
     *     bulan_up: int,
     *     bulan_upmk: int,
     *     faktor_up: float,
     *     faktor_upmk: float,
     *     up: float,
     *     upmk: float,
     *     total: float
     * }
     *
     * @throws ValidationException
     */
    public function hitungDanaPensiun(
        string $nip,
        CarbonInterface|DateTimeInterface|string|null $tanggalPerhitungan = null,
    ): array {
        $pensiunan = $this->ambilPensiunanDenganGaji($nip);
        $gaji = $pensiunan->gaji;

        if ($gaji->total === null || ! is_numeric($gaji->total) || (float) $gaji->total <= 0) {
            throw ValidationException::withMessages([
                'gaji' => 'Nilai total gaji pensiun tidak tersedia atau harus lebih besar dari 0.',
            ]);
        }

        $tanggalHitung = $this->normalisasiTanggalPerhitungan($tanggalPerhitungan);
        $masaKerja = $this->konversiMasaKerjaKeBulan($pensiunan);
        $aturan = $this->cariAturanPerhitungan($pensiunan, $tanggalHitung);

        $totalUpah = $this->bulatkanNominal((float) $gaji->total);
        $bulanUp = (int) $aturan->bulan_up;
        $bulanUpmk = (int) $aturan->bulan_upmk;
        $faktorUp = $this->bulatkanNominal((float) $aturan->faktor_up);
        $faktorUpmk = $this->bulatkanNominal((float) $aturan->faktor_upmk);

        $up = $this->hitungKomponenNominal($bulanUp, $totalUpah, $faktorUp);
        $upmk = $this->hitungKomponenNominal($bulanUpmk, $totalUpah, $faktorUpmk);
        $total = $this->bulatkanNominal($up + $upmk);

        return [
            'nip' => $pensiunan->nip,
            'id_gaji' => (int) $gaji->id_gaji,
            'id_aturan' => (int) $aturan->id_aturan,
            'tanggal' => $tanggalHitung->format('Y-m-d'),
            'masa_kerja' => $masaKerja['masa_kerja'],
            'masa_kerja_bulat' => $masaKerja['masa_kerja_bulat'],
            'masa_kerja_bulat_bulan' => $masaKerja['masa_kerja_bulat_bulan'],
            'total_upah' => $totalUpah,
            'bulan_up' => $bulanUp,
            'bulan_upmk' => $bulanUpmk,
            'faktor_up' => $faktorUp,
            'faktor_upmk' => $faktorUpmk,
            'up' => $up,
            'upmk' => $upmk,
            'total' => $total,
        ];
    }

    /**
     * Menghitung komponen dana pensiun (bulan × total_upah × faktor) dengan pembulatan 2 desimal.
     */
    private function hitungKomponenNominal(int $bulan, float $totalUpah, float $faktor): float
    {
        if (function_exists('bcmul')) {
            $hasil = bcmul(
                bcmul((string) $bulan, number_format($totalUpah, 2, '.', ''), 4),
                number_format($faktor, 2, '.', ''),
                4,
            );

            return $this->bulatkanNominal((float) $hasil);
        }

        return $this->bulatkanNominal($bulan * $totalUpah * $faktor);
    }

    /**
     * Membulatkan nominal uang ke 2 angka desimal sesuai tipe DECIMAL(16,2) di database.
     */
    private function bulatkanNominal(float $nilai): float
    {
        return round($nilai, 2);
    }

    /**
     * Memvalidasi dan menormalkan tanggal perhitungan menjadi CarbonImmutable.
     *
     * @throws ValidationException
     */
    private function normalisasiTanggalPerhitungan(
        CarbonInterface|DateTimeInterface|string|null $tanggalPerhitungan,
    ): CarbonImmutable {
        if ($tanggalPerhitungan === null) {
            return CarbonImmutable::today();
        }

        if ($tanggalPerhitungan instanceof CarbonInterface || $tanggalPerhitungan instanceof DateTimeInterface) {
            return CarbonImmutable::parse($tanggalPerhitungan->format('Y-m-d'))->startOfDay();
        }

        $nilai = trim($tanggalPerhitungan);

        $validated = Validator::make(
            ['tanggal' => $nilai === '' ? null : $nilai],
            ['tanggal' => ['required', 'date_format:Y-m-d']],
            [
                'tanggal.required' => 'Tanggal perhitungan tidak boleh kosong.',
                'tanggal.date_format' => 'Tanggal perhitungan harus berformat tanggal yang valid (YYYY-MM-DD).',
            ],
        )->validate();

        return CarbonImmutable::createFromFormat('Y-m-d', $validated['tanggal'])->startOfDay();
    }

    /**
     * Mengambil dan menormalkan nilai tanggal dari model menjadi format Y-m-d.
     */
    private function ambilNilaiTanggal(Pensiunan $pensiunan, string $kolom): ?string
    {
        try {
            $nilai = $pensiunan->getAttribute($kolom);
        } catch (Throwable) {
            $raw = $pensiunan->getAttributes()[$kolom] ?? null;

            if (! is_string($raw)) {
                return null;
            }

            $teks = trim($raw);

            return $teks === '' ? null : $teks;
        }

        if ($nilai === null) {
            return null;
        }

        if ($nilai instanceof CarbonInterface || $nilai instanceof DateTimeInterface) {
            return $nilai->format('Y-m-d');
        }

        $teks = trim((string) $nilai);

        return $teks === '' ? null : $teks;
    }
}
