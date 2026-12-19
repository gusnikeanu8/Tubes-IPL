<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBerkasPensiunanRequest;
use App\Models\BerkasPensiunan;
use App\Services\PensiunanPortalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PensiunanBerkasController extends Controller
{
    public function __construct(
        private readonly PensiunanPortalService $portalService,
    ) {}

    public function index(Request $request): View
    {
        $data = $this->portalService->buildBerkasData($request->user());

        return view('pensiunan.berkas', $data);
    }

    public function store(StoreBerkasPensiunanRequest $request): RedirectResponse
    {
        $pensiunan = $this->portalService->resolvePensiunan($request->user());

        if (! $pensiunan) {
            return redirect()
                ->route('pensiunan.berkas.index')
                ->with('error', 'Akun Anda belum terhubung dengan data pensiunan. Silakan hubungi bagian HRD.');
        }

        $validated = $request->validated();
        $jenisBerkas = $validated['jenis_berkas'];

        $existing = BerkasPensiunan::query()
            ->where('nip', $pensiunan->nip)
            ->where('jenis_berkas', $jenisBerkas)
            ->whereIn('status', [
                BerkasPensiunan::STATUS_MENUNGGU,
                BerkasPensiunan::STATUS_DISETUJUI,
            ])
            ->first();

        if ($existing) {
            return redirect()
                ->route('pensiunan.berkas.index')
                ->withInput($request->only(['jenis_berkas', 'keterangan']))
                ->withErrors([
                    'jenis_berkas' => "Berkas {$jenisBerkas} sudah diunggah dan berstatus {$existing->status}.",
                ]);
        }

        $file = $request->file('file');
        $disk = Storage::disk('local');
        $safeFolder = Str::slug($pensiunan->nip, '_');
        $path = $file->store("berkas-pensiunan/{$safeFolder}", 'local');

        if (! $path) {
            return redirect()
                ->route('pensiunan.berkas.index')
                ->with('error', 'Gagal menyimpan file berkas. Silakan coba lagi.');
        }

        $originalName = Str::limit(basename($file->getClientOriginalName()), 250, '');
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';
        $size = (int) $file->getSize();

        try {
            BerkasPensiunan::query()->create([
                'nip' => $pensiunan->nip,
                'jenis_berkas' => $jenisBerkas,
                'nama_file_asli' => $originalName !== '' ? $originalName : 'berkas',
                'path_file' => $path,
                'mime_type' => $mimeType,
                'ukuran_file' => $size,
                'keterangan' => filled($validated['keterangan'] ?? null) ? trim($validated['keterangan']) : null,
                'status' => BerkasPensiunan::STATUS_MENUNGGU,
                'tanggal_diajukan' => now()->toDateString(),
            ]);
        } catch (Throwable $e) {
            $disk->delete($path);

            throw $e;
        }

        return redirect()
            ->route('pensiunan.berkas.index')
            ->with('status', 'Berkas berhasil diunggah dan menunggu verifikasi HRD.');
    }

    public function download(Request $request, int $id): StreamedResponse|BinaryFileResponse
    {
        $berkas = $this->portalService->findOwnedBerkas($request->user(), $id);
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($berkas->path_file),
            404,
            'File berkas tidak ditemukan di penyimpanan.',
        );

        $safeName = $this->sanitizeDownloadName($berkas);

        if ($request->boolean('inline')) {
            return response()->file($disk->path($berkas->path_file), [
                'Content-Type' => $berkas->mime_type,
                'Content-Disposition' => 'inline; filename="'.$safeName.'"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return $disk->download($berkas->path_file, $safeName, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $berkas = $this->portalService->findOwnedBerkas($request->user(), $id);

        if (! $berkas->dapatDihapusOlehPensiunan()) {
            return redirect()
                ->route('pensiunan.berkas.index')
                ->with('error', 'Berkas yang sudah disetujui HRD tidak dapat dihapus.');
        }

        $path = $berkas->path_file;
        $berkas->delete();
        Storage::disk('local')->delete($path);

        return redirect()
            ->route('pensiunan.berkas.index')
            ->with('status', 'Berkas berhasil dihapus.');
    }

    private function sanitizeDownloadName(BerkasPensiunan $berkas): string
    {
        $name = str_replace(['"', "\r", "\n", '\\', '/'], '_', basename($berkas->nama_file_asli));

        return $name !== '' ? $name : 'berkas-'.$berkas->id_berkas;
    }
}
