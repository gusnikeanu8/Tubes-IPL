@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => '',
    'placeholder' => null,
    'autocomplete' => null,
    'icon' => null,
])

@php
    $fieldId = $id ?? $name;
    $errorId = $fieldId . '-error';
    $hasError = $errors->has($name);
    $errorMessage = $errors->first($name);
@endphp

<div class="login-field mb-3" data-field-wrapper>
    <label for="{{ $fieldId }}" class="form-label visually-hidden">{{ $label }}</label>

    <div class="input-group login-input-box {{ $hasError ? 'is-invalid' : '' }}" data-input-box>
        @if ($icon)
            <span class="input-group-text">
                <x-icon :name="$icon" :size="20" />
            </span>
        @endif

        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder ?? $label }}"
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            aria-required="true"
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            aria-describedby="{{ $errorId }}"
            data-validate-field="{{ $name }}"
            data-required-message="{{ $label }} wajib diisi"
            {{ $attributes->class(['form-control', 'is-invalid' => $hasError]) }}
        >

        {{ $slot }}
    </div>

    <div id="{{ $errorId }}" class="invalid-feedback" data-field-error>{{ $errorMessage }}</div>
</div>
