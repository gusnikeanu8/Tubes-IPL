@props([
    'mode' => 'create',
    'action' => '#',
    'golonganOptions' => [],
    'statusOptions' => [],
    'requireAccount' => false,
])

@php
    $isEdit = $mode === 'edit';
    $bagName = $isEdit ? 'ubahData' : 'tambahData';
    $bagErrors = $errors->getBag($bagName);
    $prefix = $isEdit ? 'edit' : 'create';
    $formAttr = $isEdit ? 'data-edit-form' : 'data-add-form';
    $resolvedAction = $isEdit ? ($bagErrors->any() ? old('edit_action', $action) : $action) : $action;
    $errorSummaryId = $prefix . 'FormAlert';
    $oldValue = fn (string $key) => $bagErrors->any() ? (string) old($key, '') : '';
@endphp

@if ($bagErrors->any())
    <div id="{{ $errorSummaryId }}">
        <x-alert type="danger" message="Data belum lengkap. Mohon lengkapi data." />
    </div>
@endif

<form method="POST" action="{{ $resolvedAction }}" novalidate {{ $formAttr }}>
    @csrf
    @if ($isEdit)
        @method('PATCH')
        <input type="hidden" name="edit_action" value="{{ $resolvedAction }}" data-edit-action-input>
    @endif

    <div class="row g-3">
        @if ($requireAccount && !$isEdit)
            <div class="col-12 col-sm-6">
                <label for="{{ $prefix }}Email" class="dash-form-label">
                    Email Akun <span class="hrd-required" aria-hidden="true">*</span>
                </label>
                <input
                    id="{{ $prefix }}Email"
                    name="email"
                    type="email"
                    value="{{ $oldValue('email') }}"
                    autocomplete="email"
                    aria-invalid="{{ $bagErrors->has('email') ? 'true' : 'false' }}"
                    @if ($bagErrors->has('email')) aria-describedby="{{ $prefix }}EmailError" @endif
                    class="form-control dash-input @if ($bagErrors->has('email')) is-invalid @endif"
                    required
                >
                @if ($bagErrors->has('email'))
                    <div id="{{ $prefix }}EmailError" class="invalid-feedback d-block">{{ $bagErrors->first('email') }}</div>
                @endif
            </div>
            <div class="col-12 col-sm-6">
                <label for="{{ $prefix }}Password" class="dash-form-label">
                    Kata Sandi Awal <span class="hrd-required" aria-hidden="true">*</span>
                </label>
                <input
                    id="{{ $prefix }}Password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    aria-invalid="{{ $bagErrors->has('password') ? 'true' : 'false' }}"
                    @if ($bagErrors->has('password')) aria-describedby="{{ $prefix }}PasswordError" @endif
                    class="form-control dash-input @if ($bagErrors->has('password')) is-invalid @endif"
                    required
                >
                @if ($bagErrors->has('password'))
                    <div id="{{ $prefix }}PasswordError" class="invalid-feedback d-block">{{ $bagErrors->first('password') }}</div>
                @endif
                <div class="form-text small">Minimal 8 karakter. Kata sandi tidak akan ditampilkan kembali.</div>
            </div>
        @endif

        <div class="col-12 col-sm-6">
            <label for="{{ $prefix }}Nama" class="dash-form-label">
                Nama <span class="hrd-required" aria-hidden="true">*</span>
            </label>
            <input
                id="{{ $prefix }}Nama"
                name="nama"
                type="text"
                value="{{ $oldValue('nama') }}"
                placeholder="Masukkan nama lengkap"
                data-field="nama"
                aria-invalid="{{ $bagErrors->has('nama') ? 'true' : 'false' }}"
                @if ($bagErrors->has('nama')) aria-describedby="{{ $prefix }}NamaError" @endif
                class="form-control dash-input @if ($bagErrors->has('nama')) is-invalid @endif"
                required
            >
            @if ($bagErrors->has('nama'))
                <div id="{{ $prefix }}NamaError" class="invalid-feedback d-block">{{ $bagErrors->first('nama') }}</div>
            @endif
        </div>

        <div class="col-12 col-sm-6">
            <label for="{{ $prefix }}Nip" class="dash-form-label">
                NIP <span class="hrd-required" aria-hidden="true">*</span>
            </label>
            <input
                id="{{ $prefix }}Nip"
                name="nip"
                type="text"
                value="{{ $oldValue('nip') }}"
                placeholder="Contoh: 198501021"
                data-field="nip"
                aria-invalid="{{ $bagErrors->has('nip') ? 'true' : 'false' }}"
                @if ($isEdit) readonly aria-readonly="true" aria-describedby="{{ $prefix }}NipHint" @elseif ($bagErrors->has('nip')) aria-describedby="{{ $prefix }}NipError" @endif
                class="form-control dash-input @if ($bagErrors->has('nip')) is-invalid @endif"
                required
            >
            @if ($isEdit)
                <div id="{{ $prefix }}NipHint" class="form-text small">NIP bersifat tetap (primary key).</div>
            @endif
            @if ($bagErrors->has('nip'))
                <div id="{{ $prefix }}NipError" class="invalid-feedback d-block">{{ $bagErrors->first('nip') }}</div>
            @endif
        </div>

        <div class="col-12 col-sm-6">
            <label for="{{ $prefix }}Golongan" class="dash-form-label">
                Golongan <span class="hrd-required" aria-hidden="true">*</span>
            </label>
            <select
                id="{{ $prefix }}Golongan"
                name="golongan"
                data-field="golongan"
                aria-invalid="{{ $bagErrors->has('golongan') ? 'true' : 'false' }}"
                @if ($bagErrors->has('golongan')) aria-describedby="{{ $prefix }}GolonganError" @endif
                class="form-select dash-input @if ($bagErrors->has('golongan')) is-invalid @endif"
                required
            >
                <option value="">Pilih Golongan</option>
                @foreach ($golonganOptions as $golongan)
                    <option value="{{ $golongan }}" @selected($oldValue('golongan') === $golongan)>
                        {{ $golongan }}
                    </option>
                @endforeach
            </select>
            @if ($bagErrors->has('golongan'))
                <div id="{{ $prefix }}GolonganError" class="invalid-feedback d-block">{{ $bagErrors->first('golongan') }}</div>
            @endif
        </div>

        <div class="col-12 col-sm-6">
            <label for="{{ $prefix }}Status" class="dash-form-label">
                Status Karyawan <span class="hrd-required" aria-hidden="true">*</span>
            </label>
            <select
                id="{{ $prefix }}Status"
                name="status"
                data-field="status"
                aria-invalid="{{ $bagErrors->has('status') ? 'true' : 'false' }}"
                @if ($bagErrors->has('status')) aria-describedby="{{ $prefix }}StatusError" @endif
                class="form-select dash-input @if ($bagErrors->has('status')) is-invalid @endif"
                required
            >
                <option value="">Pilih Status</option>
                @foreach ($statusOptions as $statusOpt)
                    <option value="{{ $statusOpt }}" @selected($oldValue('status') === $statusOpt)>
                        {{ $statusOpt }}
                    </option>
                @endforeach
            </select>
            @if ($bagErrors->has('status'))
                <div id="{{ $prefix }}StatusError" class="invalid-feedback d-block">{{ $bagErrors->first('status') }}</div>
            @endif
        </div>

        <div class="col-12">
            <label for="{{ $prefix }}TanggalPensiun" class="dash-form-label">
                Tanggal Pensiun <span class="text-muted fw-normal">(opsional)</span>
            </label>
            <input
                id="{{ $prefix }}TanggalPensiun"
                name="tanggal_pensiunan"
                type="date"
                value="{{ $oldValue('tanggal_pensiunan') }}"
                data-field="tanggal_pensiunan"
                aria-invalid="{{ $bagErrors->has('tanggal_pensiunan') ? 'true' : 'false' }}"
                @if ($bagErrors->has('tanggal_pensiunan')) aria-describedby="{{ $prefix }}TanggalPensiunError" @endif
                class="form-control dash-input @if ($bagErrors->has('tanggal_pensiunan')) is-invalid @endif"
            >
            @if ($bagErrors->has('tanggal_pensiunan'))
                <div id="{{ $prefix }}TanggalPensiunError" class="invalid-feedback d-block">{{ $bagErrors->first('tanggal_pensiunan') }}</div>
            @endif
        </div>

        {{-- Slot tambahan field rekening pada G3 --}}
        <x-hrd-rekening-fields
            :bag-errors="$bagErrors"
            :prefix="$prefix"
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
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
    </div>
</form>
