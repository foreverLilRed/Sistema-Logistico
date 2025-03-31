<?php

namespace App\Http\Controllers;

use App\Services\MovimientoService;
use App\Services\RotacionesService;
use Illuminate\Http\Request;

class ResumenIngresosController extends Controller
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
        $cantidad_ingresos_total = $this->rotacionesService->getTotalIngresosMesActual();
        $cantidad_ingresos_meta = $this->rotacionesService->getTotalIngresosHastaFecha();
        return response()->json([
            'fecha_maxima' => $this->rotacionesService->getFechaIngreso()->translatedFormat('j \d\e F'),
            'cantidad_ingresos_total' => $cantidad_ingresos_total,
            'cantidad_ingresos_meta' => $cantidad_ingresos_meta,
            'cantidad_ingresos_fuera' => $cantidad_ingresos_total - $cantidad_ingresos_meta,
            'porcentaje_cumplido' => $this->rotacionesService->getTasaCumplimiento()
        ], 201);
    }
}
