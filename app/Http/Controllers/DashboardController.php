<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $route = match ($request->user()->role) {
            'hrd' => 'dashboard.hrd',
            'keuangan' => 'dashboard.keuangan',
            'pensiunan' => 'dashboard.pensiunan',
            default => abort(403),
        };

        return redirect()->route($route);
    }

    public function show(Request $request): View
    {
        return view('dashboard', [
            'roleLabel' => match ($request->user()->role) {
                'hrd' => 'HRD',
                'keuangan' => 'Divisi Keuangan',
                'pensiunan' => 'Pensiunan',
            },
            'name' => $request->user()->nama,
        ]);
    }
}
