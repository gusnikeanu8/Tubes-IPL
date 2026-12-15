@php
    $hasAddErrors = $errors->tambahData->any();
    $hasEditErrors = $errors->ubahData->any();
@endphp

{{-- Pop-up Dialog 1: Tambah Data Pensiunan --}}
<x-dialog
    id="hrdAddDialog"
    title="Tambah Data Pensiunan"
    subtitle="Lengkapi identitas dan data kepesertaan pensiunan baru."
    :open-on-load="$hasAddErrors"
>
    <x-hrd-pensiunan-form
        mode="create"
        :action="route(($isPreview ?? true) ? 'preview.hrd.pensiunan.store' : 'hrd.pensiunan.store')"
        :golongan-options="$golonganOptions"
        :status-options="$statusOptions"
        :require-account="!($isPreview ?? true)"
    />
</x-dialog>

{{-- Pop-up Dialog 2: Edit Data Pensiunan --}}
<x-dialog
    id="hrdEditDialog"
    title="Edit Data Pensiunan"
    subtitle="Perbarui data pensiunan terpilih (NIP bersifat tetap)."
    :open-on-load="$hasEditErrors"
>
    <x-hrd-pensiunan-form
        mode="edit"
        :action="old('edit_action', '#')"
        :golongan-options="$golonganOptions"
        :status-options="$statusOptions"
        :require-account="false"
    />
</x-dialog>

{{-- Pop-up Dialog 3: Detail Pensiunan (diisi dari data-* baris tabel) --}}
<x-dialog
    id="hrdDetailDialog"
    title="Detail Pensiunan"
    subtitle="Ringkasan informasi kepesertaan dan rekening terdaftar."
>
    <div class="hrd-detail-grid mb-4">
        <div class="payout-breakdown-row">
            <span class="text-muted">Nama Lengkap</span>
            <span class="fw-bold text-navy" data-detail-field="nama">-</span>
        </div>
        <div class="payout-breakdown-row">
            <span class="text-muted">NIP</span>
            <span class="fw-semibold" data-detail-field="nip">-</span>
        </div>
        <div class="payout-breakdown-row">
            <span class="text-muted">Golongan</span>
            <span class="fw-semibold" data-detail-field="golongan">-</span>
        </div>
        <div class="payout-breakdown-row">
            <span class="text-muted">Tanggal Pensiun</span>
            <span class="fw-semibold" data-detail-field="tanggal_label">-</span>
        </div>
        <div class="payout-breakdown-row">
            <span class="text-muted">Status</span>
            <span class="fw-bold" data-detail-field="status">-</span>
        </div>
        <div class="payout-breakdown-row">
            <span class="text-muted">Nama Bank</span>
            <span class="fw-semibold" data-detail-field="nama_bank">-</span>
        </div>
        <div class="payout-breakdown-row">
            <span class="text-muted">Nomor Rekening</span>
            <span class="hrd-mono fw-semibold" data-detail-field="nomor_rekening">-</span>
        </div>
        <div class="payout-breakdown-row border-bottom-0">
            <span class="text-muted">Nama Pemilik Rekening</span>
            <span class="fw-semibold" data-detail-field="nama_pemilik_rekening">-</span>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button
            type="button"
            class="btn btn-outline-primary btn-login-outline px-4"
            data-dialog-close
        >
            Tutup
        </button>
    </div>
</x-dialog>

{{-- Pop-up Dialog 4: Hapus Data Pensiunan --}}
<x-dialog
    id="hrdDeleteDialog"
    title="Hapus Data?"
    size="sm"
    variant="confirm"
    icon="trash"
>
    <p class="small text-muted mb-4">
        Apakah Anda yakin ingin menghapus data <strong data-delete-target-nama>peserta</strong> (NIP <span data-delete-target-nip>-</span>)?
    </p>

    <form method="POST" action="" data-delete-form>
        @csrf
        @method('DELETE')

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
                class="btn btn-danger hrd-btn-danger px-4"
            >
                Hapus
            </button>
        </div>
    </form>
</x-dialog>

{{-- Pop-up Dialog 5: Ubah Status? --}}
<x-dialog
    id="hrdStatusDialog"
    title="Ubah Status?"
    size="sm"
    variant="confirm"
    icon="check-circle"
>
    <p class="small text-muted mb-4">
        Ubah status <strong data-status-target-nama>peserta</strong> (NIP <span data-status-target-nip>-</span>) dari <strong>Aktif</strong> menjadi <strong>Pensiun</strong>?
    </p>

    <form method="POST" action="" data-status-form>
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="Pensiun">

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
                class="btn btn-danger hrd-btn-danger px-4"
            >
                Pensiun
            </button>
        </div>
    </form>
</x-dialog>
