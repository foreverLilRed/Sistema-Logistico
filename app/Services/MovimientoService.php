<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\Devolucion;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Stock;
use App\Services\StockService;
use Illuminate\Container\Container;

class MovimientoService
{
    protected StockService $stockService;

    private array $rotacionInternaPositiva = [
        Compra::class
    ];

    private array $rotacionInternaNegativa = [
        Salida::class
    ];

    private array $rotacionExternaPositiva = [
        Devolucion::class
    ];

    private array $rotacionExternaNegativa = [
        Reserva::class
    ];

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
}
