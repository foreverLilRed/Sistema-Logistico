<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\Devolucion;
use App\Models\Ingreso;
use App\Models\Movimiento;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Stock;
use App\Models\Venta;
use App\Services\StockService;
use Carbon\Carbon;
use Exception;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class MovimientoService
{
    protected StockService $stockService;

    private array $rotacionInternaPositiva = [
        Devolucion::class
    ];

    private array $rotacionInternaNegativa = [
        Reserva::class
    ];

    private array $rotacionExternaPositiva = [
        Compra::class,
        Ingreso::class
    ];

    private array $rotacionExternaNegativa = [
        Salida::class,
        Venta::class
    ];


    public function ingresos()
    {
        return array_merge(
            $this->rotacionExternaPositiva,
            $this->rotacionInternaPositiva
        );
    }

    public function salidas()
    {
        return array_merge(
            $this->rotacionExternaNegativa,
            $this->rotacionInternaNegativa
        );
    }

    public function cantidades($IdStock): array
    {
        $stock = Stock::where('id', '=', $IdStock)->firstOrFail();

        $result = [];

        $rotaciones = [
            'interna' => [
                'positivos' => $this->rotacionInternaPositiva,
                'negativos' => $this->rotacionInternaNegativa,
            ],
            'externa' => [
                'positivos' => $this->rotacionExternaPositiva,
                'negativos' => $this->rotacionExternaNegativa,
            ],
        ];

        foreach ($rotaciones as $tipo => $movimientos) {
            $result[$tipo] = [
                'positivos' => $stock->movimientos()->whereIn('movible_type', $movimientos['positivos'])->sum('monto'),
                'negativos' => $stock->movimientos()->whereIn('movible_type', $movimientos['negativos'])->sum('monto'),
            ];
        }

        return $result;
    }

    public function verificarRotacionExterna(string $tipo_clase)
    {
        return in_array($tipo_clase, array_merge($this->rotacionExternaNegativa, $this->rotacionInternaNegativa));
    }

    public function getConsumosQuery(): Builder
    {
        return Movimiento::query()->where('movible_type', '=', Salida::class);
    }

    public function getIngresosQuery(): Builder
    {
        return Movimiento::query()->where('movible_type', '=', Ingreso::class);
    }

    public function borrarMovimiento(Movimiento $movimiento)
    {
        try {
            DB::transaction(function () use ($movimiento) {
                $movimiento->movible()->delete();
                $movimiento->delete();
            });

        } catch (Exception $e) {
            throw new Exception("Error al eliminar el movimiento: " . $e->getMessage());
        }
    }

    public function getConsumosTotalesPorFecha(string $fecha_inicio, string $fecha_fin, string $periodo = 'dia')
    {
        $query = Movimiento::query()
            ->where('movible_type', Salida::class)
            ->whereBetween('fecha', [$fecha_inicio, $fecha_fin]);

        switch ($periodo) {
            case 'semana':
                return $query->selectRaw("
                        YEAR(fecha) as anio,
                        MONTH(fecha) as mes,
                        WEEK(fecha, 3) - WEEK(DATE_SUB(DATE(fecha), INTERVAL DAY(fecha)-1 DAY), 3) + 1 as semana,
                        SUM(monto) as total
                    ")
                    ->groupByRaw("YEAR(fecha), MONTH(fecha), semana")
                    ->orderByRaw("YEAR(fecha), MONTH(fecha), semana")
                    ->get()
                    ->map(function ($item) {
                        $nombreMes = Carbon::create()->month($item->mes)->locale('es')->isoFormat('MMMM');
                        return [
                            'grupo' => "Semana {$item->semana} de " . ucfirst($nombreMes),
                            'total' => $item->total
                        ];
                    });

            case 'mes':
                return $query->selectRaw("DATE_FORMAT(fecha, '%Y-%m') as grupo, SUM(monto) as total")
                    ->groupByRaw("DATE_FORMAT(fecha, '%Y-%m')")
                    ->orderByRaw("DATE_FORMAT(fecha, '%Y-%m')")
                    ->get()
                    ->map(function ($item) {
                        $fecha = Carbon::createFromFormat('Y-m', $item->grupo);
                        return [
                            'grupo' => $fecha->locale('es')->isoFormat('MMMM [de] YYYY'),
                            'total' => $item->total
                        ];
                    });

            case 'dia':
            default:
                return $query->selectRaw("DATE(fecha) as fecha, SUM(monto) as total")
                    ->groupByRaw("DATE(fecha)")
                    ->orderByRaw("DATE(fecha)")
                    ->get()
                    ->map(function ($item) {
                        $fecha = Carbon::parse($item->fecha)->locale('es');
                        return [
                            'grupo' => $fecha->isoFormat('dddd D [de] MMMM'), // ej. "martes 4 de junio"
                            'total' => $item->total
                        ];
                    });
        }
    }

}
