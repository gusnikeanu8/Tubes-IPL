@php
    // Satu sumber kebenaran untuk nama aplikasi dan label identitas di seluruh halaman login.
    $appName = 'JM RetirePlan';
    $identityLabel = 'Username atau Email';
@endphp

@extends('layouts.guest')

@section('title', 'Login - ' . $appName)

@section('content')
    <div class="card login-card mx-auto">
        <div class="row g-0">
            <div class="col-md-6 d-none d-md-flex flex-column align-items-center justify-content-center p-5 login-brand-panel">
                <div class="login-panel-glow-top" aria-hidden="true"></div>

                <svg
                    class="login-panel-wave"
                    viewBox="0 0 360 220"
                    preserveAspectRatio="none"
                    aria-hidden="true"
                    focusable="false"
                >
                    <path
                        class="login-panel-wave-secondary"
                        d="M0 95 C 75 75, 130 140, 215 155 C 285 168, 325 188, 360 220 L 0 220 Z"
                    />
                    <path
                        class="login-panel-wave-primary"
                        d="M0 135 C 85 115, 135 178, 225 190 C 280 198, 320 208, 350 220 L 0 220 Z"
                    />
                </svg>

                <div class="login-brand-content d-flex flex-column align-items-center text-center gap-4">
                    <x-brand-logo size="besar" :alt="'Logo ' . $appName" />
                    <p class="login-brand-heading mb-0">{{ $appName }}!</p>
                </div>
            </div>

            <div class="col-12 col-md-6 login-form-panel d-flex flex-column justify-content-center p-4 p-sm-5">
                <h1 class="login-title mb-2">Login</h1>
                <p class="login-subtitle mb-4">Silakan masukkan akun Anda</p>

                <form method="POST" action="{{ route('login.attempt') }}" novalidate data-login-form>
                    @csrf

                    <x-form-field
                        name="email"
                        :label="$identityLabel"
                        type="text"
                        :value="old('email')"
                        autocomplete="username"
                        icon="user"
                    />

                    <x-form-field
                        name="password"
                        label="Password"
                        type="password"
                        autocomplete="current-password"
                        icon="lock"
                        data-password-input
                    >
                        <button
                            type="button"
                            class="login-password-toggle"
                            data-password-toggle
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <span data-password-icon-hidden>
                                <x-icon name="eye-off" :size="20" />
                            </span>
                            <span class="d-none" data-password-icon-visible>
                                <x-icon name="eye" :size="20" />
                            </span>
                        </button>
                    </x-form-field>

                    @if ($errors->has('login'))
                        <x-alert :message="$errors->first('login')" />
                    @endif

                    <div class="mt-3 pt-1">
                        <x-button type="submit" variant="primary" icon="arrow-right" data-submit-button>
                            Masuk
                        </x-button>
                    </div>
                </form>

                {{-- Hapus baris @include ini jika tim memutuskan tidak menyediakan login Google dan pendaftaran mandiri. --}}
                @include('auth.partials.alternative-actions')
            </div>
        </div>
    </div>
@endsection
