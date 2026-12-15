<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const STAFF_ROLES = ['hrd', 'keuangan'];

    public function show(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau Email wajib diisi.',
            'login.string' => 'Username atau Email harus berupa teks.',
            'login.max' => 'Username atau Email tidak boleh lebih dari 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
        ]);

        $user = User::query()
            ->where(function (Builder $query) use ($credentials): void {
                $query->where(function (Builder $query) use ($credentials): void {
                    $query->whereIn('role', self::STAFF_ROLES)
                        ->where('email', $credentials['login']);
                })->orWhere(function (Builder $query) use ($credentials): void {
                    $query->where('role', 'pensiunan')
                        ->whereHas('pensiunan', function (Builder $query) use ($credentials): void {
                            $query->where('nip', $credentials['login']);
                        });
                });
            })
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return redirect()->route('login')
                ->withInput($request->only('login'))
                ->withErrors([
                    'login' => 'Username/email atau password salah.',
                ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route(match ($user->role) {
            'hrd' => 'dashboard.hrd',
            'keuangan' => 'dashboard.keuangan',
            'pensiunan' => 'dashboard.pensiunan',
        });
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
