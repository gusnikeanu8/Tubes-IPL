<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranRequest;
use App\Models\HistoriPembayaran;
use App\Models\PerhitunganPensiun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KeuanganPembayaranController extends Controller
{
    /**
     * Menampilkan formulir pencatatan histori pembayaran berdasarkan hasil perhitungan di database.
     */
    public function create(): View
    {
        $existingRefs = HistoriPembayaran::query()
            ->pluck('no_referensi')
            ->flip()
            ->all();

        $nextRefSequence = ((int) HistoriPembayaran::query()->max('id_pembayaran')) + 1;

        $kandidatModels = PerhitunganPensiun::query()
            ->with(['pensiunan', 'gaji'])
            ->whereDoesntHave('historiPembayaran', function ($query): void {
                $query->where('status', HistoriPembayaran::STATUS_BERHASIL);
            })
            ->orderBy('id_perhitungan')
            ->get();

        $kandidatPembayaran = [];

        foreach ($kandidatModels as $perhitungan) {
            $suggestedRef = $this->generateUniqueReference($nextRefSequence, $existingRefs);
            $existingRefs[$suggestedRef] = true;
            $nextRefSequence++;

            $kandidatPembayaran[] = $this->formatKandidatPembayaran($perhitungan, $suggestedRef);
        }

        return view('keuangan.buat-pembayaran', [
            'kandidatPembayaran' => $kandidatPembayaran,
            'formAction' => $this->resolveStoreAction(),
        ]);
    }

    /**
     * Menyimpan catatan histori pembayaran baru setelah melewati validasi server & nominal.
     */
    public function store(StorePembayaranRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pembayaran = DB::transaction(function () use ($request, $validated): HistoriPembayaran {
            $sudahBerhasil = HistoriPembayaran::query()
                ->where('id_perhitungan', (int) $validated['id_perhitungan'])
                ->where('status', HistoriPembayaran::STATUS_BERHASIL)
                ->lockForUpdate()
                ->exists();

            if ($sudahBerhasil) {
                throw ValidationException::withMessages([
                    'id_perhitungan' => 'Hasil perhitungan ini sudah memiliki catatan pembayaran berstatus Berhasil.',
                ]);
            }

            return HistoriPembayaran::query()->create([
                'nip' => $validated['nip'],
                'id_perhitungan' => (int) $validated['id_perhitungan'],
                'tanggal' => $validated['tanggal'],
                'jumlah' => round((float) $validated['jumlah'], 2),
                'status' => $validated['status'],
                'id_keuangan' => $request->user()->id,
                'no_referensi' => $validated['no_referensi'],
            ]);
        });

        $message = "Catatan pembayaran {$pembayaran->no_referensi} berhasil disimpan.";

        if (Route::has('keuangan.pembayaran.show')) {
            return redirect()
                ->route('keuangan.pembayaran.show', $pembayaran->id_pembayaran)
                ->with('status', $message);
        }

        return redirect()
            ->route('keuangan.pembayaran.create')
            ->with('status', $message);
    }

    /**
     * Memperbarui status simulasi pembayaran (Berhasil / Diproses / Gagal) pada catatan yang ada.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $pembayaran = HistoriPembayaran::query()->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(HistoriPembayaran::STATUSES)],
        ], [
            'status.required' => 'Status pembayaran wajib dipilih.',
            'status.in' => 'Status pembayaran harus berupa Berhasil, Diproses, atau Gagal.',
        ]);

        $nextStatus = $validated['status'];

        if (
            $pembayaran->status === HistoriPembayaran::STATUS_BERHASIL
            && $nextStatus !== HistoriPembayaran::STATUS_BERHASIL
        ) {
            return back()->withErrors([
                'status' => 'Status pembayaran yang sudah Berhasil tidak dapat diubah kembali.',
            ]);
        }

        DB::transaction(function () use ($pembayaran, $nextStatus): void {
            if ($nextStatus === HistoriPembayaran::STATUS_BERHASIL) {
                $sudahAdaBerhasilLain = HistoriPembayaran::query()
                    ->where('id_perhitungan', $pembayaran->id_perhitungan)
                    ->where('status', HistoriPembayaran::STATUS_BERHASIL)
                    ->where('id_pembayaran', '!=', $pembayaran->id_pembayaran)
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAdaBerhasilLain) {
                    throw ValidationException::withMessages([
                        'status' => 'Hasil perhitungan ini sudah memiliki catatan pembayaran berstatus Berhasil.',
                    ]);
                }
            }

            $pembayaran->update([
                'status' => $nextStatus,
            ]);
        });

        $message = "Status catatan pembayaran #{$pembayaran->id_pembayaran} berhasil diperbarui menjadi {$nextStatus}.";

        if (Route::has('keuangan.pembayaran.show')) {
            return redirect()
                ->route('keuangan.pembayaran.show', $pembayaran->id_pembayaran)
                ->with('status', $message);
        }

        return back()->with('status', $message);
    }

    /**
     * Memetakan model perhitungan + relasi pensiunan ke struktur kandidat formulir buat-pembayaran.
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
     *     total: float,
     *     suggested_ref: string
     * }
     */
    private function formatKandidatPembayaran(PerhitunganPensiun $perhitungan, string $suggestedRef): array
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
            'suggested_ref' => $suggestedRef,
        ];
    }

    /**
     * Menghasilkan nomor referensi unik berformat TRX-000001 yang belum ada di database.
     *
     * @param  array<string, mixed>  $existingRefs
     */
    private function generateUniqueReference(int &$sequence, array $existingRefs): string
    {
        do {
            $candidate = 'TRX-'.str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
            $sequence++;
        } while (isset($existingRefs[$candidate]));

        return $candidate;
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
