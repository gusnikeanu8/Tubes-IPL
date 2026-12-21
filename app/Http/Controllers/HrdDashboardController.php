<?php

namespace App\Http\Controllers;

use App\Models\Pensiunan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HrdDashboardController extends Controller
{
    private const GOLONGAN_OPTIONS = [
        'II/d',
        'III/a',
        'III/b',
        'III/c',
        'III/d',
        'IV/a',
        'IV/b',
        'IV/c',
    ];

    private const STATUS_OPTIONS = ['Aktif', 'Pensiun'];

    public function dashboard(Request $request): View
    {
        $summary = [
            'total_pensiunan' => Pensiunan::query()->count(),
            'aktif_count' => Pensiunan::query()->where('status', 'Aktif')->count(),
            'pensiun_count' => Pensiunan::query()->where('status', 'Pensiun')->count(),
        ];

        return view('hrd.dashboard', [
            'namaHrd' => $request->user()->nama,
            'summary' => $summary,
            'pensiunanBaru' => Pensiunan::query()
                ->orderByDesc('created_at')
                ->orderByDesc('nip')
                ->limit(3)
                ->get(),
            'verifikasiSummary' => [
                'menunggu_count' => 0,
                'disetujui_count' => 0,
                'ditolak_count' => 0,
                'total_count' => 0,
            ],
            'antreanVerifikasi' => collect(),
            'jumlahVerifikasiMenunggu' => 0,
            'jumlahNotifikasiBelumDibaca' => 0,
        ]);
    }

    public function pensiunan(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(self::STATUS_OPTIONS)],
        ]);
        $keyword = trim((string) ($filters['q'] ?? ''));
        $statusFilter = (string) ($filters['status'] ?? '');

        $query = Pensiunan::query();
        $this->applySearch($query, $keyword);
        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        return view('hrd.pensiunan', [
            'namaHrd' => $request->user()->nama,
            'pensiunanList' => $query->orderBy('nama')->get(),
            'totalPensiunan' => Pensiunan::query()->count(),
            'golonganOptions' => self::GOLONGAN_OPTIONS,
            'statusOptions' => self::STATUS_OPTIONS,
            'q' => $keyword,
            'statusFilter' => $statusFilter,
            'jumlahVerifikasiMenunggu' => 0,
            'jumlahNotifikasiBelumDibaca' => 0,
        ]);
    }

    public function storePensiunan(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('tambahData', [
            ...$this->pensiunanRules(true),
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ], $this->validationMessages());

        DB::transaction(function () use ($validated, $request): void {
            $user = User::query()->create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'pensiunan',
            ]);

            Pensiunan::query()->create([
                ...$this->pensiunanData($validated),
                'tanggal_pensiunan' => $validated['tanggal_pensiunan']
                    ?? ($validated['status'] === 'Pensiun' ? now()->toDateString() : null),
                'id_user' => $user->id,
                'id_hrd' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('hrd.pensiunan.index')
            ->with('status', 'Data pensiunan berhasil ditambahkan');
    }

    public function updatePensiunan(Request $request, string $nip): RedirectResponse
    {
        $validated = $request->validateWithBag('ubahData', $this->pensiunanRules(), $this->validationMessages());

        DB::transaction(function () use ($validated, $nip): void {
            $pensiunan = Pensiunan::query()->whereKey($nip)->lockForUpdate()->firstOrFail();
            $data = $this->pensiunanData($validated, false);

            if ($validated['status'] === 'Pensiun' && empty($data['tanggal_pensiunan'])) {
                $data['tanggal_pensiunan'] = $pensiunan->tanggal_pensiunan ?? now()->toDateString();
            }

            $pensiunan->update($data);
            $pensiunan->user()->update(['nama' => $validated['nama']]);
        });

        return redirect()
            ->route('hrd.pensiunan.index')
            ->with('status', 'Data pensiunan berhasil diperbarui');
    }

    public function updateStatus(string $nip): RedirectResponse
    {
        $pensiunan = Pensiunan::query()->whereKey($nip)->firstOrFail();
        abort_unless($pensiunan->status === 'Aktif', 422, 'Hanya pensiunan berstatus Aktif yang dapat diubah ke Pensiun.');

        $pensiunan->update([
            'status' => 'Pensiun',
            'tanggal_pensiunan' => $pensiunan->tanggal_pensiunan ?? now()->toDateString(),
        ]);

        return redirect()
            ->route('hrd.pensiunan.index')
            ->with('status', 'Status pensiunan berhasil diperbarui');
    }

    public function destroyPensiunan(string $nip): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($nip): bool {
            $pensiunan = Pensiunan::query()->whereKey($nip)->lockForUpdate()->firstOrFail();
            $hasFinancialRecords = $pensiunan->gaji()->exists()
                || $pensiunan->perhitungan()->exists()
                || $pensiunan->rekapPencairan()->exists();

            $user = $pensiunan->user;
            $userHasOtherReferences = $user && (
                $user->pensiunanDikelolaHrd()->exists()
                || $user->perhitunganKeuangan()->exists()
                || $user->rekapPencairanKeuangan()->exists()
            );

            if ($hasFinancialRecords || $userHasOtherReferences) {
                return false;
            }

            $pensiunan->delete();
            $user?->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()
                ->route('hrd.pensiunan.index')
                ->with('error', 'Data pensiunan tidak dapat dihapus karena masih terhubung dengan data lain.');
        }

        return redirect()
            ->route('hrd.pensiunan.index')
            ->with('status', 'Data pensiunan berhasil dihapus');
    }

    public function rekening(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:30'],
        ]);
        $keyword = trim((string) ($filters['q'] ?? ''));
        $nipFilter = (string) ($filters['nip'] ?? '');

        $query = Pensiunan::query();
        $this->applySearch($query, $keyword, true);
        if ($nipFilter !== '') {
            $query->where('nip', $nipFilter);
        }

        return view('hrd.rekening', [
            'namaHrd' => $request->user()->nama,
            'rekeningList' => $query->orderBy('nama')->get(),
            'allPensiunan' => Pensiunan::query()->orderBy('nama')->get(['nip', 'nama']),
            'totalRekening' => Pensiunan::query()->count(),
            'q' => $keyword,
            'nipFilter' => $nipFilter,
            'jumlahVerifikasiMenunggu' => 0,
            'jumlahNotifikasiBelumDibaca' => 0,
        ]);
    }

    public function updateRekening(Request $request, string $nip): RedirectResponse
    {
        $validated = $request->validateWithBag('ubahRekening', [
            'nama_bank' => ['nullable', 'string', 'max:100'],
            'nomor_rekening' => ['nullable', 'regex:/^[0-9]{1,30}$/'],
            'nama_pemilik_rekening' => ['nullable', 'string', 'max:100'],
        ], [
            'nomor_rekening.regex' => 'Nomor Rekening harus terdiri dari 1 sampai 30 digit.',
        ]);

        Pensiunan::query()->whereKey($nip)->firstOrFail()->update($validated);

        return redirect()
            ->route('hrd.rekening.index')
            ->with('status', 'Data rekening berhasil diperbarui');
    }

    private function pensiunanRules(bool $creating = false): array
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'golongan' => ['required', Rule::in(self::GOLONGAN_OPTIONS)],
            'status' => ['required', Rule::in(self::STATUS_OPTIONS)],
            'tanggal_pensiunan' => ['nullable', 'date'],
            'nama_bank' => ['nullable', 'string', 'max:100'],
            'nomor_rekening' => ['nullable', 'regex:/^[0-9]{1,30}$/'],
            'nama_pemilik_rekening' => ['nullable', 'string', 'max:100'],
        ];

        if ($creating) {
            $rules['nip'] = ['required', 'string', 'max:30', Rule::unique('pensiunan', 'nip')];
        }

        return $rules;
    }

    private function pensiunanData(array $validated, bool $includeNip = true): array
    {
        $data = [
            'nama' => $validated['nama'],
            'golongan' => $validated['golongan'],
            'status' => $validated['status'],
            'tanggal_pensiunan' => $validated['tanggal_pensiunan'] ?? null,
            'nama_bank' => $validated['nama_bank'] ?? null,
            'nomor_rekening' => $validated['nomor_rekening'] ?? null,
            'nama_pemilik_rekening' => $validated['nama_pemilik_rekening'] ?? null,
        ];

        if ($includeNip) {
            $data['nip'] = $validated['nip'];
            $data['tanggal_masuk'] = null;
        }

        return $data;
    }

    private function validationMessages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'golongan.required' => 'Golongan wajib dipilih.',
            'golongan.in' => 'Golongan tidak valid.',
            'status.required' => 'Status Karyawan wajib dipilih.',
            'status.in' => 'Status Karyawan harus Aktif atau Pensiun.',
            'tanggal_pensiunan.date' => 'Tanggal pensiun tidak valid.',
            'nomor_rekening.regex' => 'Nomor Rekening harus terdiri dari 1 sampai 30 digit.',
            'email.required' => 'Email wajib diisi untuk membuat akun pensiunan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min' => 'Kata sandi awal minimal 8 karakter.',
        ];
    }

    private function applySearch(Builder $query, string $keyword, bool $includeBank = false): void
    {
        if ($keyword === '') {
            return;
        }

        $query->where(function (Builder $search) use ($keyword, $includeBank): void {
            $search->where('nama', 'like', '%'.$keyword.'%')
                ->orWhere('nip', 'like', '%'.$keyword.'%');

            if ($includeBank) {
                $search->orWhere('nama_bank', 'like', '%'.$keyword.'%');
            }
        });
    }
}
