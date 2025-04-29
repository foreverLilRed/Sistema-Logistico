<?php

namespace App\Http\Controllers;

use App\Services\SegmentacionService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Request as FacadeRequest;

class DashboardController extends Controller
{
    private SegmentacionService $segmentacionService;
    public function __construct(SegmentacionService $segmentacionService)
    {
        $this->segmentacionService = $segmentacionService;
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $consumo_area_inicio = FacadeRequest::get('segmentacion_area_inicio', now()->startOfMonth()->format('Y-m-d'));
        $consumo_area_fin = FacadeRequest::get('segmentacion_area_fin', now()->endOfMonth()->format('Y-m-d'));
        return Inertia::render('Dashboard',[
            'segmentacion_consumos_area' => fn() => $this->segmentacionService->consumos_area($consumo_area_inicio, $consumo_area_fin),
        ]);
    }
}
