<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Services\InventarioService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Str;

class HistorialInventarioController extends Controller
{
    private InventarioService $inventarioService;

    public function __construct(InventarioService $inventarioService)
    {
        $this->inventarioService = $inventarioService;
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        Carbon::setLocale('es'); 
    
        $fechaMadre = Carbon::parse(env('FECHA_MADRE'));
        $year = Carbon::now()->year;
    
        $fechasInicioMes = collect(range(1, 12))->map(function ($mes) use ($year) {
            return Carbon::create($year, $mes, 1);
        });
    
        $almacenes = Almacen::all();
    
        $resultado = $fechasInicioMes->map(function ($fecha) use ($almacenes, $fechaMadre) {
            $subday = $fecha->copy()->subDay();
            $inicioMes = $fecha->copy()->startOfMonth();
            $finMes = $fecha->copy()->endOfMonth();
    
            $inventarios = $almacenes->map(function ($almacen) use ($fechaMadre, $subday, $inicioMes, $finMes) {
                $stock = $this->inventarioService->getStockTotal($almacen->id, $fechaMadre->copy(), $subday);
                $entradas = $this->inventarioService->getEntradasEnFechas($almacen->id, $inicioMes, $finMes);
                $salidas = $this->inventarioService->getSalidasEnFechas($almacen->id, $inicioMes, $finMes);
    
                return [
                    'almacen' => $almacen->nombre,
                    'stock' => $stock,
                    'entradas' => $entradas,
                    'salidas' => $salidas
                ];
            });
    
            $inicioInventario = $inventarios->sum('stock');
            $ingresos = $inventarios->sum('entradas');
            $salidas = $inventarios->sum('salidas');
            $stockFinal = $inicioInventario + $ingresos - $salidas;
    
            return [
                'mes' => ucfirst($fecha->translatedFormat('F')),
                'fecha_inicio' => $fechaMadre->copy(),
                'fecha_busqueda' => $subday,
                'almacenes' => $inventarios,
                'inicio_inventario' => $inicioInventario,  
                'ingresos' => $ingresos,                   
                'salidas' => $salidas,                     
                'stock_final' => $stockFinal
            ];
        });

        return Inertia::render('Inventarios/Index', [
            'data' => $resultado,
        ]);
    }
}