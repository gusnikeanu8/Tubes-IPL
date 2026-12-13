<?php

namespace App\Http\Controllers;

use App\Models\AturanPerhitungan;
use Illuminate\Http\Request;

class AturanPerhitunganController extends Controller
{
    public function index()
    {
        $aturan = AturanPerhitungan::orderBy('min_bulan')
            ->paginate(10);

        return view('keuangan.aturan.index', compact('aturan'));
    }

    public function show($id)
    {
        $aturan = AturanPerhitungan::findOrFail($id);

        return view('keuangan.aturan.show', compact('aturan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'min_bulan' => ['required', 'integer', 'min:0'],
            'max_bulan' => ['nullable', 'integer', 'gt:min_bulan'],
            'bulan_up' => ['required', 'integer', 'min:0'],
            'bulan_upmk' => ['required', 'integer', 'min:0'],
            'faktor_up' => ['required', 'numeric', 'min:0'],
            'faktor_upmk' => ['required', 'numeric', 'min:0'],
            'mulai' => ['required', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:mulai'],
        ]);

        if ($this->aturanBertumpangTindih($validated)) {
            return back()
                ->withErrors([
                    'min_bulan' => 'Rentang masa kerja dan periode berlaku bertabrakan dengan aturan lain.',
                ])
                ->withInput();
        }

        AturanPerhitungan::create($validated);

        return redirect()
            ->route('keuangan.aturan.index')
            ->with('success', 'Aturan perhitungan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $aturan = AturanPerhitungan::findOrFail($id);

        $validated = $request->validate([
            'min_bulan' => ['required', 'integer', 'min:0'],
            'max_bulan' => ['nullable', 'integer', 'gt:min_bulan'],
            'bulan_up' => ['required', 'integer', 'min:0'],
            'bulan_upmk' => ['required', 'integer', 'min:0'],
            'faktor_up' => ['required', 'numeric', 'min:0'],
            'faktor_upmk' => ['required', 'numeric', 'min:0'],
            'mulai' => ['required', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:mulai'],
        ]);

        if ($this->aturanBertumpangTindih(
            $validated,
            (int) $aturan->id_aturan
        )) {
            return back()
                ->withErrors([
                    'min_bulan' => 'Rentang masa kerja dan periode berlaku bertabrakan dengan aturan lain.',
                ])
                ->withInput();
        }

        $aturan->update($validated);

        return redirect()
            ->route('keuangan.aturan.index')
            ->with('success', 'Aturan perhitungan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $aturan = AturanPerhitungan::findOrFail($id);

        $aturan->delete();

        return redirect()
            ->route('keuangan.aturan.index')
            ->with('success', 'Aturan perhitungan berhasil dihapus.');
    }

    private function aturanBertumpangTindih(
        array $data,
        ?int $ignoreId = null
    ): bool {
        $query = AturanPerhitungan::query();

        $maxBulan = $data['max_bulan'] ?? null;
        $sampai = $data['sampai'] ?? null;

        if ($ignoreId !== null) {
            $query->where('id_aturan', '!=', $ignoreId);
        }

        // Memeriksa benturan rentang masa kerja
        if ($maxBulan !== null) {
            $query->where('min_bulan', '<', $maxBulan);
        }

        $query->where(function ($q) use ($data) {
            $q->whereNull('max_bulan')
                ->orWhere('max_bulan', '>', $data['min_bulan']);
        });

        // Memeriksa benturan periode berlaku
        if ($sampai !== null) {
            $query->whereDate('mulai', '<=', $sampai);
        }

        $query->where(function ($q) use ($data) {
            $q->whereNull('sampai')
                ->orWhereDate('sampai', '>=', $data['mulai']);
        });

        return $query->exists();
    }
}
