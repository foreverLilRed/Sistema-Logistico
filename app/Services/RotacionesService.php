<?php

namespace App\Services;

use App\Models\Configuracion;
use App\Models\Movimiento;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class RotacionesService
{
    private MovimientoService $movimientoService;

    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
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

        $porcentaje = ($ingresosActuales / $ingresosMeta) * 100;
        return round(min($porcentaje, 100), 2);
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
}