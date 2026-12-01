<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const ROLES = ['hrd', 'keuangan', 'pensiunan'];

    public function show(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus berupa alamat email yang valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::query()
            ->where('email', $credentials['email'])
            ->whereIn('role', self::ROLES)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->withErrors([
                    'login' => 'Username atau password salah',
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
