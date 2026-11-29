{{-- Elemen non-fungsional tanpa dukungan backend (lihat docs/BACKEND_CONTRACT.md bagian "Butuh keputusan tim"). --}}
<div class="login-divider my-4" role="separator" aria-label="atau">
    <span class="login-divider-line" aria-hidden="true"></span>
    <span>atau</span>
    <span class="login-divider-line" aria-hidden="true"></span>
</div>

<x-button
    type="button"
    variant="outline"
    icon="google"
    icon-position="left"
    aria-disabled="true"
>
    Login dengan Google
</x-button>

<p class="login-register-prompt text-center mt-4 mb-0">
    Belum punya akun?
    <a href="#" class="login-register-link" aria-disabled="true">Daftar di sini</a>
</p>
