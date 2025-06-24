<?php

namespace App\Http\Controllers;

use App\Services\MovimientoService;
use App\Services\SegmentacionService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Request as FacadeRequest;

class DashboardController extends Controller
{
    private SegmentacionService $segmentacionService;
    private StockService $stockService;
    public function __construct(SegmentacionService $segmentacionService, StockService $stockService)
    {
        $this->segmentacionService = $segmentacionService;
        $this->stockService = $stockService;
    }
    /**
     * Handle the incoming request.
     */
    
    public function __invoke(Request $request)
    {
        $filtros_consumos_totales = $request->validate([
            'consumos_totales_inicio' => 'nullable|date',
            'consumos_totales_fin' => 'nullable|date|after:consumos_totales_inicio',
            'consumos_totales_periodo' => 'nullable|in:semana,mes,dia'
        ]);

        $consumo_area_inicio = FacadeRequest::get('segmentacion_area_inicio', now()->startOfMonth()->format('Y-m-d'));
        $consumo_area_fin = FacadeRequest::get('segmentacion_area_fin', now()->endOfMonth()->format('Y-m-d'));
        return Inertia::render('Dashboard',[
            'segmentacion_consumos_area' => fn() => $this->segmentacionService->consumos_area($consumo_area_inicio, $consumo_area_fin),
            'agotados' => fn() => $this->stockService->getStockAgotados()->reverse()->take(30),
            'peligro' => fn() => $this->stockService->getStockPeligro()->reverse()->take(30),
            'consumos_totales' => fn() => app(MovimientoService::class)->getConsumosTotalesPorFecha(
                $filtros_consumos_totales['consumos_totales_inicio'] ?? now()->startOfMonth()->format('Y-m-d'),
                $filtros_consumos_totales['consumos_totales_fin'] ?? now()->endOfMonth()->format('Y-m-d'),
                $filtros_consumos_totales['consumos_totales_periodo'] ?? 'semana'
            ),
        ]);
    }
}
