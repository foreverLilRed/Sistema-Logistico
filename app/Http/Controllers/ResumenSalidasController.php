<?php

namespace App\Http\Controllers;

use App\Services\RotacionesService;
use Illuminate\Http\Request;

class ResumenSalidasController extends Controller
{
    private RotacionesService $rotacionesService;

    public function __construct(RotacionesService $rotacionesService){
        $this->rotacionesService = $rotacionesService;
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return response()->json([
            'cantidad_salidas_mes' => $this->rotacionesService->getTotalSalidasMesActual() ?? 0,
            'item_mas_demandado' => $this->rotacionesService->getItemMasDemandado()->nombre ?? 'Inexistente',
            'rotacion' => $this->rotacionesService->getPorcentajeRotacion() ?? 0
        ], 201);
    }
}
