<?php
namespace App\Services;

use App\Exceptions\StockInsuficienteException;
use App\Models\Stock;

class StockService
{

    protected MovimientoService $movimientoService;

    public function __construct()
    {
        $this->movimientoService = new MovimientoService();
    }
    public function stockTotal(Stock $stock)
    {
        $cantidades = $this->movimientoService->cantidades($stock);

        return $cantidades['externa']['positivos'] - $cantidades['externa']['negativos'];
    }

    public function stockDisponible(Stock $stock)
    {
        $cantidades = $this->movimientoService->cantidades($stock);

        $stockTotal = $cantidades['externa']['positivos'] - $cantidades['externa']['negativos'];
        $stockInterno = $cantidades['interna']['positivos'] - $cantidades['interna']['negativos'];

        return $stockTotal + $stockInterno;
    }

    public function disponible(Stock $stock, $cantidad, $disponible = true)
    {
        $stockActual = $disponible ? $this->stockDisponible($stock) : $this->stockTotal($stock);
        
        if ($stockActual < $cantidad) {
            throw new StockInsuficienteException("Stock insuficiente: requerido $cantidad, disponible $stockActual.");
        }
        
        return true;
    }
}