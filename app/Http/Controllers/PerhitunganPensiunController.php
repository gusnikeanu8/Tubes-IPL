<?php

namespace App\Http\Controllers;

use App\Models\Pensiunan;
use App\Models\GajiPensiun;
use App\Models\AturanPerhitungan;
use App\Models\PerhitunganPensiun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PerhitunganPensiunController extends Controller
{
    public function index()
    {
        $perhitungan = PerhitunganPensiun::with([
            'pensiunan',
            'gajiPensiun',
            'aturanPerhitungan',
        ])->latest('tanggal')->paginate(10);

        return view('keuangan.perhitungan.index', compact('perhitungan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => ['required', 'exists:pensiunan,nip'],
        ]);

        $pensiunan = Pensiunan::where('nip', $validated['nip'])
            ->firstOrFail();

        $gaji = GajiPensiun::where('nip', $pensiunan->nip)
            ->first();

        if (!$gaji || $gaji->total === null || $gaji->total <= 0) {
            return back()->withErrors([
                'nip' => 'Data gaji pensiun belum tersedia atau tidak valid.',
            ]);
        }

        $tanggalMasuk = Carbon::parse($pensiunan->tanggal_masuk);
        $tanggalPensiun = Carbon::parse($pensiunan->tanggal_pensiunan);
        $tanggalHitung = now();

        if ($tanggalPensiun->lt($tanggalMasuk)) {
            return back()->withErrors([
                'nip' => 'Tanggal pensiun tidak boleh sebelum tanggal masuk.',
            ]);
        }

        // Menghitung masa kerja aktual dalam bulan
        $selisihMasaKerja = $tanggalMasuk->diff($tanggalPensiun);

$masaKerja = ($selisihMasaKerja->y * 12)
    + $selisihMasaKerja->m;

        // Membulatkan masa kerja berdasarkan sisa bulan
        $tahun = intdiv($masaKerja, 12);
        $sisaBulan = $masaKerja % 12;

        if ($sisaBulan >= 6) {
            $tahun++;
        }

        // Mengubah hasil pembulatan tahun menjadi bulan
        $masaKerjaBulat = $tahun;
        $masaKerjaUntukAturan = $tahun * 12;

        // Mencari aturan yang sesuai
        $aturan = AturanPerhitungan::where(
            'min_bulan',
            '<=',
            $masaKerjaUntukAturan
        )
            ->where(function ($query) use ($masaKerjaUntukAturan) {
                $query->whereNull('max_bulan')
                    ->orWhere('max_bulan', '>', $masaKerjaUntukAturan);
            })
            ->whereDate('mulai', '<=', $tanggalHitung)
            ->where(function ($query) use ($tanggalHitung) {
                $query->whereNull('sampai')
                    ->orWhereDate('sampai', '>=', $tanggalHitung);
            })
            ->first();

        if (!$aturan) {
            return back()->withErrors([
                'nip' => 'Aturan perhitungan untuk masa kerja ini tidak ditemukan.',
            ]);
        }

        // Mengambil nilai gaji dan parameter aturan
        $totalUpah = (float) $gaji->total;
        $bulanUp = $aturan->bulan_up;
        $bulanUpmk = $aturan->bulan_upmk;
        $faktorUp = (float) $aturan->faktor_up;
        $faktorUpmk = (float) $aturan->faktor_upmk;

        // Menghitung UP, UPMK, dan total dana pensiun
        $up = $bulanUp * $totalUpah * $faktorUp;
        $upmk = $bulanUpmk * $totalUpah * $faktorUpmk;
        $total = $up + $upmk;

        // Menyimpan hasil perhitungan
        DB::transaction(function () use (
            $pensiunan,
            $gaji,
            $aturan,
            $tanggalHitung,
            $masaKerja,
            $masaKerjaBulat,
            $totalUpah,
            $bulanUp,
            $bulanUpmk,
            $faktorUp,
            $faktorUpmk,
            $up,
            $upmk,
            $total
        ) {
            PerhitunganPensiun::create([
                'nip' => $pensiunan->nip,
                'id_gaji' => $gaji->id_gaji,
                'id_aturan' => $aturan->id_aturan,
                'id_keuangan' => auth()->id(),
                'tanggal' => $tanggalHitung,
                'masa_kerja' => $masaKerja,
                'masa_kerja_bulat' => $masaKerjaBulat,
                'total_upah' => $totalUpah,
                'bulan_up' => $bulanUp,
                'bulan_upmk' => $bulanUpmk,
                'faktor_up' => $faktorUp,
                'faktor_upmk' => $faktorUpmk,
                'up' => $up,
                'upmk' => $upmk,
                'total' => $total,
            ]);
        });

        return redirect()
            ->route('keuangan.perhitungan.index')
            ->with('success', 'Perhitungan dana pensiun berhasil disimpan.');
    }

    public function show($id)
    {
        $perhitungan = PerhitunganPensiun::with([
            'pensiunan',
            'gajiPensiun',
            'aturanPerhitungan',
        ])->findOrFail($id);

        return view('keuangan.perhitungan.show', compact('perhitungan'));
    }
}
