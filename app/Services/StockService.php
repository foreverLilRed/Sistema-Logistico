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

    public function stockTotal($IdStock){
        return $this->stockExterno($IdStock);
    }


    public function stockDisponible($IdStock){
        return $this->stockExterno($IdStock) + $this->stockInterno($IdStock);
    }

    public function stockInterno($IdStock){
        $cantidades = $this->movimientoService->cantidades($IdStock);
        return $cantidades['interna']['positivos'] - $cantidades['interna']['negativos'];
    }
    
    public function stockExterno($IdStock){
        $cantidades = $this->movimientoService->cantidades($IdStock);
        return $cantidades['externa']['positivos'] - $cantidades['externa']['negativos'];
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
