<?php

namespace App\Http\Controllers;

use App\Models\AturanPerhitungan;
use App\Models\Pensiunan;
use App\Models\PerhitunganPensiun;
use App\Services\PerhitunganPensiunService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KeuanganPerhitunganController extends Controller
{
    public function __construct(
        private readonly PerhitunganPensiunService $perhitunganService,
    ) {}

    /**
     * Menampilkan halaman perhitungan dana pensiun dengan data aktual dari database.
     */
    public function index(): View
    {
        $aturanList = AturanPerhitungan::query()
            ->orderBy('min_bulan')
            ->orderBy('id_aturan')
            ->get()
            ->map(fn (AturanPerhitungan $aturan): array => $this->formatAturan($aturan))
            ->values()
            ->all();

        $kandidatPensiunan = Pensiunan::query()
            ->with('gaji')
            ->orderBy('nip')
            ->get()
            ->map(fn (Pensiunan $pensiunan): array => $this->formatKandidatPensiunan($pensiunan))
            ->values()
            ->all();

        $perhitunganModels = PerhitunganPensiun::query()
            ->with('pensiunan')
            ->withExists('historiPembayaran')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_perhitungan')
            ->get();

        $daftarPerhitungan = $perhitunganModels
            ->map(fn (PerhitunganPensiun $perhitungan): array => $this->formatDaftarPerhitungan($perhitungan))
            ->values()
            ->all();

        $belumDicatatModels = $perhitunganModels->filter(
            fn (PerhitunganPensiun $perhitungan): bool => ! (bool) $perhitungan->histori_pembayaran_exists,
        );

        $totalBelumDicatat = (float) $belumDicatatModels->sum(
            fn (PerhitunganPensiun $perhitungan): float => (float) $perhitungan->total,
        );

        $ringkasan = [
            'total_terhitung' => $perhitunganModels->count(),
            'belum_dicatat' => $belumDicatatModels->count(),
            'total_belum_dicatat_fmt' => $this->formatRupiahSingkat($totalBelumDicatat),
            'jumlah_aturan' => count($aturanList),
        ];

        return view('keuangan.perhitungan', [
            'aturanList' => $aturanList,
            'kandidatPensiunan' => $kandidatPensiunan,
            'daftarPerhitungan' => $daftarPerhitungan,
            'ringkasan' => $ringkasan,
            'formAction' => $this->resolveFormAction(),
        ]);
    }

    /**
     * Memvalidasi input, menghitung dana pensiun di server, dan menyimpan hasilnya ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'exists:pensiunan,nip'],
            'tanggal' => ['required', 'date'],
        ], [
            'nip.required' => 'NIP pensiunan wajib dipilih.',
            'nip.exists' => 'Data pensiunan dengan NIP tersebut tidak ditemukan.',
            'tanggal.required' => 'Tanggal perhitungan wajib diisi.',
            'tanggal.date' => 'Tanggal perhitungan harus berupa tanggal yang valid.',
        ]);

        try {
            $hasil = $this->perhitunganService->hitungDanaPensiun(
                $validated['nip'],
                CarbonImmutable::parse($validated['tanggal']),
            );
        } catch (ValidationException $e) {
            return back()
                ->withInput($request->only(['nip', 'tanggal']))
                ->withErrors($e->errors());
        }

        DB::transaction(function () use ($hasil): void {
            PerhitunganPensiun::query()->create([
                'nip' => $hasil['nip'],
                'id_gaji' => $hasil['id_gaji'],
                'id_aturan' => $hasil['id_aturan'],
                'id_keuangan' => auth()->id(),
                'tanggal' => $hasil['tanggal'],
                'masa_kerja' => $hasil['masa_kerja'],
                'masa_kerja_bulat' => $hasil['masa_kerja_bulat'],
                'total_upah' => $hasil['total_upah'],
                'bulan_up' => $hasil['bulan_up'],
                'bulan_upmk' => $hasil['bulan_upmk'],
                'faktor_up' => $hasil['faktor_up'],
                'faktor_upmk' => $hasil['faktor_upmk'],
                'up' => $hasil['up'],
                'upmk' => $hasil['upmk'],
                'total' => $hasil['total'],
            ]);
        });

        return $this->redirectKeHalamanPerhitungan()
            ->with('status', 'Perhitungan dana pensiun berhasil disimpan.');
    }

    /**
     * Memetakan model aturan perhitungan ke struktur yang dipakai Blade dan JS kalkulator.
     *
     * @return array{
     *     id_aturan: int,
     *     min_bulan: int,
     *     max_bulan: int|null,
     *     bulan_up: int,
     *     bulan_upmk: int,
     *     faktor_up: float,
     *     faktor_upmk: float,
     *     mulai: string|null,
     *     sampai: string|null
     * }
     */
    private function formatAturan(AturanPerhitungan $aturan): array
    {
        return [
            'id_aturan' => (int) $aturan->id_aturan,
            'min_bulan' => (int) $aturan->min_bulan,
            'max_bulan' => $aturan->max_bulan !== null ? (int) $aturan->max_bulan : null,
            'bulan_up' => (int) $aturan->bulan_up,
            'bulan_upmk' => (int) $aturan->bulan_upmk,
            'faktor_up' => (float) $aturan->faktor_up,
            'faktor_upmk' => (float) $aturan->faktor_upmk,
            'mulai' => $aturan->mulai?->format('Y-m-d'),
            'sampai' => $aturan->sampai?->format('Y-m-d'),
        ];
    }

    /**
     * Memetakan data pensiunan dan relasi gaji menjadi item kandidat pada dropdown form.
     *
     * @return array{
     *     id_gaji: int|null,
     *     nip: string,
     *     nama: string,
     *     golongan: string,
     *     jabatan: string,
     *     pokok: float,
     *     tunjangan: float,
     *     total_upah: float,
     *     tanggal_masuk: string,
     *     tanggal_pensiunan: string,
     *     masa_kerja: int
     * }
     */
    private function formatKandidatPensiunan(Pensiunan $pensiunan): array
    {
        $gaji = $pensiunan->gaji;

        return [
            'id_gaji' => $gaji?->id_gaji !== null ? (int) $gaji->id_gaji : null,
            'nip' => (string) $pensiunan->nip,
            'nama' => (string) $pensiunan->nama,
            'golongan' => (string) $pensiunan->golongan,
            'jabatan' => (string) ($gaji?->jabatan ?? '-'),
            'pokok' => (float) ($gaji?->pokok ?? 0),
            'tunjangan' => (float) ($gaji?->tunjangan ?? 0),
            'total_upah' => (float) ($gaji?->total ?? 0),
            'tanggal_masuk' => $pensiunan->tanggal_masuk?->format('Y-m-d') ?? '',
            'tanggal_pensiunan' => $pensiunan->tanggal_pensiunan?->format('Y-m-d') ?? '',
            'masa_kerja' => $this->hitungMasaKerjaAman($pensiunan),
        ];
    }

    /**
     * Memetakan baris perhitungan pensiun untuk kebutuhan tabel dan filter Blade.
     *
     * @return array{
     *     id_perhitungan: int,
     *     nip: string,
     *     nama: string,
     *     golongan: string,
     *     masa_kerja_bulat: int,
     *     total_upah_fmt: string,
     *     up_fmt: string,
     *     upmk_fmt: string,
     *     total_fmt: string,
     *     status_bayar: string
     * }
     */
    private function formatDaftarPerhitungan(PerhitunganPensiun $perhitungan): array
    {
        $sudahDicatat = (bool) $perhitungan->histori_pembayaran_exists;

        return [
            'id_perhitungan' => (int) $perhitungan->id_perhitungan,
            'nip' => (string) $perhitungan->nip,
            'nama' => (string) ($perhitungan->pensiunan?->nama ?? '-'),
            'golongan' => (string) ($perhitungan->pensiunan?->golongan ?? '-'),
            'masa_kerja_bulat' => (int) $perhitungan->masa_kerja_bulat,
            'total_upah_fmt' => $this->formatRupiah($perhitungan->total_upah),
            'up_fmt' => $this->formatRupiah($perhitungan->up),
            'upmk_fmt' => $this->formatRupiah($perhitungan->upmk),
            'total_fmt' => $this->formatRupiah($perhitungan->total),
            'status_bayar' => $sudahDicatat ? 'Sudah Dicatat' : 'Belum Dicatat',
        ];
    }

    /**
     * Mengambil masa kerja aktual (bulan) dari service agar logika perhitungan tidak diduplikasi.
     */
    private function hitungMasaKerjaAman(Pensiunan $pensiunan): int
    {
        try {
            return $this->perhitunganService->hitungMasaKerja($pensiunan)['masa_kerja'];
        } catch (ValidationException) {
            return 0;
        }
    }

    /**
     * Menentukan URL aksi form perhitungan sesuai rute yang tersedia saat ini.
     */
    private function resolveFormAction(): string
    {
        if (Route::has('keuangan.perhitungan.store')) {
            return route('keuangan.perhitungan.store');
        }

        if (Route::has('preview.keuangan.perhitungan.store')) {
            return route('preview.keuangan.perhitungan.store');
        }

        return '#';
    }

    /**
     * Mengarahkan kembali ke halaman perhitungan sesuai rute yang tersedia.
     */
    private function redirectKeHalamanPerhitungan(): RedirectResponse
    {
        if (Route::has('keuangan.perhitungan')) {
            return redirect()->route('keuangan.perhitungan');
        }

        if (Route::has('keuangan.perhitungan.index')) {
            return redirect()->route('keuangan.perhitungan.index');
        }

        return back();
    }

    private function formatRupiah(float|int|string|null $nominal): string
    {
        if ($nominal === null || $nominal === '') {
            return 'Rp 0';
        }

        return 'Rp '.number_format((float) $nominal, 0, ',', '.');
    }

    private function formatRupiahSingkat(float $nominal): string
    {
        if ($nominal <= 0) {
            return 'Rp 0';
        }

        if ($nominal >= 1_000_000_000) {
            return 'Rp '.number_format($nominal / 1_000_000_000, 2, ',', '.').' M';
        }

        if ($nominal >= 1_000_000) {
            $juta = number_format($nominal / 1_000_000, 2, ',', '.');
            $juta = rtrim(rtrim($juta, '0'), ',');

            return 'Rp '.$juta.' Jt';
        }

        return $this->formatRupiah($nominal);
    }
}
