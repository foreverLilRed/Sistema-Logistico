<?php
namespace App\Services;

use App\Exceptions\StockInsuficienteException;
use App\Models\Stock;
use Illuminate\Container\Container;

class StockService
{
    protected MovimientoService $movimientoService;

    public function __construct()
    {
        $this->movimientoService = new MovimientoService();
    }

    public function stockTotal($IdStock)
    {
        $cantidades = $this->movimientoService->cantidades($IdStock);
        return $cantidades['externa']['negativos'] - $cantidades['externa']['positivos'];
    }

    public function stockDisponible($IdStock)
    {
        $cantidades = $this->movimientoService->cantidades($IdStock);
        $stockTotal = $cantidades['externa']['positivos'] - $cantidades['externa']['negativos'];
        $stockInterno = $cantidades['interna']['positivos'] - $cantidades['interna']['negativos'];
        return $stockTotal + $stockInterno;
    }

    public function disponible($IdStock, $cantidad, $tipo_clase, $disponible = true)
    {
        $resultado = $this->movimientoService->verificarRotacionExterna($tipo_clase);

        if ($resultado) {
            $stockActual = $disponible ? $this->stockDisponible($IdStock) : $this->stockTotal($IdStock);
        
            if ($stockActual < $cantidad) {
                throw new StockInsuficienteException("Stock insuficiente: requerido $cantidad, disponible $stockActual.");
            }

            return true;
        }
        
        return true;
    }
}
