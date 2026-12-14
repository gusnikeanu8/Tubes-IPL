<x-dialog
    id="hrdVerifikasiDialog"
    title="Konfirmasi Verifikasi"
    size="sm"
    variant="confirm"
    icon="file-text"
>
    <p class="small text-muted mb-4">
        Apakah Anda yakin ingin <strong data-verifikasi-action-label>memverifikasi</strong> berkas
        <strong data-verifikasi-jenis>-</strong> milik
        <strong data-verifikasi-nama>peserta</strong>
        (NIP <span data-verifikasi-nip>-</span>)?
    </p>

    <form method="POST" action="" data-verifikasi-form>
        @csrf
        @method('PATCH')
        <input type="hidden" name="keputusan" value="disetujui" data-verifikasi-keputusan-input>

        <div class="d-flex justify-content-center gap-2">
            <button
                type="button"
                class="btn btn-outline-secondary hrd-btn-cancel px-4"
                data-dialog-close
            >
                Batal
            </button>
            <button
                type="submit"
                class="btn btn-warning btn-login-primary px-4"
                data-verifikasi-submit-btn
            >
                Setujui
            </button>
        </div>
    </form>
</x-dialog>
