@php
    $bagErrors = $errors->ubahRekening;
    $resolvedAction = $bagErrors->any() ? old('rekening_action', '#') : '#';
    $oldValue = fn (string $key) => $bagErrors->any() ? (string) old($key, '') : '';
@endphp

<x-dialog
    id="hrdRekeningDialog"
    title="Edit Rekening Pensiunan"
    subtitle="Perbarui nama bank, nomor rekening, dan pemilik rekening pensiunan."
    :open-on-load="$bagErrors->any()"
>
    @if ($bagErrors->any())
        <x-alert type="danger" message="Data belum lengkap. Mohon lengkapi data." />
    @endif

    <div class="report-audit-box mb-3">
        <div class="small text-muted">Pensiunan Terpilih</div>
        <div class="fw-bold text-navy" data-rekening-target-nama>{{ $bagErrors->any() ? old('target_nama', 'peserta') : 'peserta' }}</div>
        <div class="small text-muted">NIP <span data-rekening-target-nip>{{ $bagErrors->any() ? old('target_nip', '-') : '-' }}</span></div>
    </div>

    <form method="POST" action="{{ $resolvedAction }}" novalidate data-rekening-form>
        @csrf
        @method('PATCH')
        <input type="hidden" name="rekening_action" value="{{ $resolvedAction }}" data-rekening-action-input>
        <input type="hidden" name="target_nama" value="{{ $bagErrors->any() ? old('target_nama', '') : '' }}" data-rekening-nama-input>
        <input type="hidden" name="target_nip" value="{{ $bagErrors->any() ? old('target_nip', '') : '' }}" data-rekening-nip-input>

        <div class="row g-3">
            <x-hrd-rekening-fields
                :bag-errors="$bagErrors"
                prefix="rek"
                :old-value="$oldValue"
            />
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <button
                type="button"
                class="btn btn-outline-primary btn-login-outline px-3"
                data-dialog-close
            >
                Batal
            </button>
            <button
                type="submit"
                class="btn btn-warning btn-login-primary px-4"
            >
                Simpan Rekening
            </button>
        </div>
    </form>
</x-dialog>
