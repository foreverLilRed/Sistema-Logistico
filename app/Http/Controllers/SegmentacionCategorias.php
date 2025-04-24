<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SegmentacionCategorias extends Controller
{
    private StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $categorias = Categoria::with('items.stocks')->get();
    
        $data = [];
        $totalUnidades = 0;
        $totalCosto = 0;
    
        foreach ($categorias as $categoria) {
            $stockTotalCategoria = 0;
    
            foreach ($categoria->items as $item) {
                foreach ($item->stocks as $stock) {
                    $stockTotal = $this->stockService->stockTotal($stock->id);
                    $stockTotalCategoria += $stockTotal;
    
                    $totalUnidades += $stockTotal;
                    $totalCosto += $stock->costoTotal(); 
                }
            }
    
            $data[] = [
                'categoria' => $categoria->nombre,
                'total_stock' => $stockTotalCategoria,
            ];
        }
    
        $dataConPorcentaje = collect($data)->map(function ($cat) use ($totalUnidades) {
            return [
                'categoria' => $cat['categoria'],
                'total_stock' => $cat['total_stock'],
                'porcentaje' => $totalUnidades > 0
                    ? round(($cat['total_stock'] / $totalUnidades) * 100, 2)
                    : 0
            ];
        });
    
        $costoPromedioPonderado = $totalUnidades > 0
            ? round($totalCosto / $totalUnidades, 2)
            : 0;
    
        return [
            'costo_promedio_ponderado' => $costoPromedioPonderado,
            'segmentacion' => $dataConPorcentaje,
            'total' => $totalUnidades,
        ];
    }
    
}
