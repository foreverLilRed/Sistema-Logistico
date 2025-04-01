<?php

namespace App\Services;

use App\Models\Configuracion;
use App\Models\Item;
use App\Models\Movimiento;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class RotacionesService
{
    private MovimientoService $movimientoService;
    private StockService $stockService;

    public function __construct(MovimientoService $movimientoService, StockService $stockService)
    {
        $this->movimientoService = $movimientoService;
        $this->stockService = $stockService;
    }

    public function getFechaIngreso(): CarbonInterface
    {
        $diasIngreso = (int) Configuracion::get('dias_ingreso', env('DIAS_INGRESO', 7));
        $now = Carbon::now();

        return Carbon::create($now->year, $now->month, $diasIngreso);
    }

    public function getTotalIngresosHastaFecha(): float
    {
        return $this->calcularIngresosPeriodo($this->getFechaIngreso());
    }

    public function getTotalIngresosMesActual(): float
    {
        return $this->calcularIngresosPeriodo(Carbon::today());
    }

    public function getTasaCumplimiento(): float
    {
        $ingresosMeta = $this->getTotalIngresosHastaFecha();
        $ingresosActuales = $this->getTotalIngresosMesActual();

        if ($ingresosMeta <= 0 || $ingresosActuales <= 0) {
            return 0.0;
        }

        $porcentaje = ($ingresosMeta / $ingresosActuales) * 100;
        return round($porcentaje, 2);
    }

    private function calcularIngresosPeriodo(CarbonInterface $fechaFin): float
    {
        return $this->createIngresosQuery(
            Carbon::today()->startOfMonth(),
            $fechaFin
        )->sum('monto');
    }

    private function createIngresosQuery(
        CarbonInterface $inicio,
        CarbonInterface $fin
    ): Builder {
        return Movimiento::query()->whereIn('movible_type', $this->movimientoService->ingresos())
            ->whereBetween('fecha', [
                $inicio->startOfDay(),
                $fin->endOfDay()
            ]);
    }

    private function calcularSalidasPeriodo(CarbonInterface $fechaFin): float
    {
        return $this->createSalidasQuery(
            Carbon::today()->startOfMonth(),
            $fechaFin
        )->sum('monto');
    }

    private function createSalidasQuery(CarbonInterface $inicio, CarbonInterface $fin){
        return Movimiento::query()->whereIn('movible_type', $this->movimientoService->salidas())
            ->whereBetween('fecha',[
                $inicio->startOfDay(),
                $fin->endOfDay()
            ]);
    }

    public function getTotalSalidasMesActual(): float
    {
        return $this->calcularSalidasPeriodo(Carbon::today());
    }

    public function getItemMasDemandado(){
        return Movimiento::query()
            ->whereIn('movible_type', $this->movimientoService->salidas())
            ->selectRaw('stock_id, COUNT(*) as total')
            ->groupBy('stock_id')
            ->orderByDesc('total')
            ->with('stock.item')
            ->first()?->stock?->item;
    }

    public function getPorcentajeRotacion(){
        $item = Item::find($this->getItemMasDemandado()->id);

        if (!$item) {
            return null; 
        }

        $stock = $item->stocks()->first(); 

        $stockTotal = $this->stockService->stockTotal($stock->id);

        $movimientos = Movimiento::query()
            ->where('stock_id',$stock->id)
                ->whereIn('movible_type',$this->movimientoService->salidas())
                    ->sum('monto');
                    
        return round(
            (float) $stockTotal / (float) $movimientos, 2
        ); 
    }
}