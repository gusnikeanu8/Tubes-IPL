<?php

namespace App\Http\Controllers;

use App\Services\PensiunanPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PensiunanDashboardController extends Controller
{
    public function __construct(
        private readonly PensiunanPortalService $portalService,
    ) {}

    public function index(Request $request): View
    {
        $data = $this->portalService->buildDashboardData($request->user());

        return view('pensiunan.dashboard', $data);
    }

    public function perhitungan(Request $request): View
    {
        $data = $this->portalService->buildPerhitunganData($request->user());

        return view('pensiunan.perhitungan', $data);
    }

    public function histori(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'from', 'to']);
        $data = $this->portalService->buildHistoriData($request->user(), $filters);

        return view('pensiunan.histori', $data);
    }

    public function showHistori(Request $request, int $id): View
    {
        $data = $this->portalService->findOwnedHistori($request->user(), $id);

        return view('pensiunan.histori-detail', $data);
    }

    public function profil(Request $request): View
    {
        $data = $this->portalService->buildProfilData($request->user());

        return view('pensiunan.profil', $data);
    }
}
