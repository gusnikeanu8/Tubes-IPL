<?php

namespace App\Http\Controllers;

use App\Models\GajiPensiun;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GajiPensiunController extends Controller
{
    public function index(Request $request)
    {
        $query = GajiPensiun::with('pensiunan');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhereHas('pensiunan', function ($p) use ($search) {
                        $p->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        $gajiPensiun = $query->latest()->paginate(10);

        return view('keuangan.gaji.index', compact('gajiPensiun'));
    }

    public function show($id)
    {
        $gajiPensiun = GajiPensiun::with('pensiunan')
            ->findOrFail($id);

        return view('keuangan.gaji.show', compact('gajiPensiun'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => [
                'required',
                'exists:pensiunan,nip',
                'unique:gaji_pensiun,nip',
            ],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'pokok' => ['nullable', 'numeric', 'min:0'],
            'tunjangan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $pokok = $validated['pokok'] ?? 0;
        $tunjangan = $validated['tunjangan'] ?? 0;

        $validated['total'] = $pokok + $tunjangan;

        GajiPensiun::create($validated);

        return redirect()
            ->route('keuangan.gaji.index')
            ->with('success', 'Data gaji pensiun berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $gajiPensiun = GajiPensiun::findOrFail($id);

        $validated = $request->validate([
            'nip' => [
                'required',
                'exists:pensiunan,nip',
                Rule::unique('gaji_pensiun', 'nip')
                    ->ignore($gajiPensiun->id_gaji, 'id_gaji'),
            ],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'pokok' => ['nullable', 'numeric', 'min:0'],
            'tunjangan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $pokok = $validated['pokok'] ?? 0;
        $tunjangan = $validated['tunjangan'] ?? 0;

        $validated['total'] = $pokok + $tunjangan;

        $gajiPensiun->update($validated);

        return redirect()
            ->route('keuangan.gaji.index')
            ->with('success', 'Data gaji pensiun berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gajiPensiun = GajiPensiun::findOrFail($id);
        $gajiPensiun->delete();

        return redirect()
            ->route('keuangan.gaji.index')
            ->with('success', 'Data gaji pensiun berhasil dihapus.');
    }
}
