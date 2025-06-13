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
use DB;
use Exception;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;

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
        Compra::class, Ingreso::class
    ];

    private array $rotacionExternaNegativa = [
        Salida::class, Venta::class
    ];


    public function ingresos(){
        return array_merge(
            $this->rotacionExternaPositiva,
            $this->rotacionInternaPositiva
        );
    }

    public function salidas(){
        return array_merge(
            $this->rotacionExternaNegativa,
            $this->rotacionInternaNegativa
        );
    }

    public function cantidades($IdStock): array
    {
        $stock = Stock::where('id','=', $IdStock)->firstOrFail();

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

    public function getConsumosQuery(): Builder {
        return Movimiento::query()->where('movible_type', '=', Salida::class);
    }

    public function borrarMovimiento(Movimiento $movimiento){
        try {
            DB::transaction(function() use ($movimiento) {
                $movimiento->movible()->delete();
                $movimiento->delete();
            });

        } catch (Exception $e) {
            throw new Exception("Error al eliminar el movimiento: " . $e->getMessage());
        }
    }
}
