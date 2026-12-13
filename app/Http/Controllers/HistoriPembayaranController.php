<?php

namespace App\Http\Controllers;

use App\Models\HistoriPembayaran;
use App\Models\PerhitunganPensiun;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HistoriPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = HistoriPembayaran::with([
            'pensiunan',
            'perhitunganPensiun',
            'keuangan',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('no_referensi', 'like', "%{$search}%");
            });
        }

        $histori = $query->latest('tanggal')->paginate(10);

        return view('keuangan.histori.index', compact('histori'));
    }

    public function show($id)
    {
        $histori = HistoriPembayaran::with([
            'pensiunan',
            'perhitunganPensiun',
            'keuangan',
        ])->findOrFail($id);

        return view('keuangan.histori.show', compact('histori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_perhitungan' => [
                'required',
                'exists:perhitungan_pensiun,id_perhitungan',
            ],
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'status' => [
                'required',
                Rule::in(['Berhasil', 'Gagal', 'Diproses']),
            ],
            'no_referensi' => [
                'required',
                'string',
                'max:50',
                'unique:histori_pembayaran,no_referensi',
            ],
        ]);

        $perhitungan = PerhitunganPensiun::findOrFail(
            $validated['id_perhitungan']
        );

        HistoriPembayaran::create([
            'nip' => $perhitungan->nip,
            'id_perhitungan' => $perhitungan->id_perhitungan,
            'tanggal' => $validated['tanggal'],
            'jumlah' => $validated['jumlah'],
            'status' => $validated['status'],
            'id_keuangan' => auth()->id(),
            'no_referensi' => $validated['no_referensi'],
        ]);

        return redirect()
            ->route('keuangan.histori.index')
            ->with('success', 'Histori pembayaran berhasil dicatat.');
    }
}
