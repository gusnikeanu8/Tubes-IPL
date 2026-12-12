@props([
    'bagErrors',
    'prefix' => 'create',
    'oldValue' => null,
])

@php
    $resolveValue = $oldValue ?? fn (string $key) => $bagErrors->any() ? (string) old($key, '') : '';
@endphp

<div class="col-12 col-sm-6">
    <label for="{{ $prefix }}NamaBank" class="dash-form-label">
        Nama Bank <span class="text-muted fw-normal">(opsional)</span>
    </label>
    <input
        id="{{ $prefix }}NamaBank"
        name="nama_bank"
        type="text"
        value="{{ $resolveValue('nama_bank') }}"
        placeholder="Contoh: Bank Mandiri, BRI, BNI, BCA"
        data-field="nama_bank"
        aria-invalid="{{ $bagErrors->has('nama_bank') ? 'true' : 'false' }}"
        @if ($bagErrors->has('nama_bank')) aria-describedby="{{ $prefix }}NamaBankError" @endif
        class="form-control dash-input @if ($bagErrors->has('nama_bank')) is-invalid @endif"
    >
    @if ($bagErrors->has('nama_bank'))
        <div id="{{ $prefix }}NamaBankError" class="invalid-feedback d-block">{{ $bagErrors->first('nama_bank') }}</div>
    @endif
</div>

<div class="col-12 col-sm-6">
    <label for="{{ $prefix }}NomorRekening" class="dash-form-label">
        Nomor Rekening <span class="text-muted fw-normal">(opsional)</span>
    </label>
    <input
        id="{{ $prefix }}NomorRekening"
        name="nomor_rekening"
        type="text"
        inputmode="numeric"
        value="{{ $resolveValue('nomor_rekening') }}"
        placeholder="Contoh: 1000000001"
        data-field="nomor_rekening"
        aria-invalid="{{ $bagErrors->has('nomor_rekening') ? 'true' : 'false' }}"
        @if ($bagErrors->has('nomor_rekening')) aria-describedby="{{ $prefix }}NomorRekeningError" @endif
        class="form-control dash-input hrd-mono @if ($bagErrors->has('nomor_rekening')) is-invalid @endif"
    >
    @if ($bagErrors->has('nomor_rekening'))
        <div id="{{ $prefix }}NomorRekeningError" class="invalid-feedback d-block">{{ $bagErrors->first('nomor_rekening') }}</div>
    @endif
</div>

<div class="col-12">
    <label for="{{ $prefix }}NamaPemilikRekening" class="dash-form-label">
        Nama Pemilik Rekening <span class="text-muted fw-normal">(opsional)</span>
    </label>
    <input
        id="{{ $prefix }}NamaPemilikRekening"
        name="nama_pemilik_rekening"
        type="text"
        value="{{ $resolveValue('nama_pemilik_rekening') }}"
        placeholder="Sesuai buku rekening"
        data-field="nama_pemilik_rekening"
        aria-invalid="{{ $bagErrors->has('nama_pemilik_rekening') ? 'true' : 'false' }}"
        @if ($bagErrors->has('nama_pemilik_rekening')) aria-describedby="{{ $prefix }}NamaPemilikRekeningError" @endif
        class="form-control dash-input @if ($bagErrors->has('nama_pemilik_rekening')) is-invalid @endif"
    >
    @if ($bagErrors->has('nama_pemilik_rekening'))
        <div id="{{ $prefix }}NamaPemilikRekeningError" class="invalid-feedback d-block">{{ $bagErrors->first('nama_pemilik_rekening') }}</div>
    @endif
</div>
