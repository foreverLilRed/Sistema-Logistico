<?php

namespace App\Rules;

use App\Models\Stock;
use App\Services\StockService;
use Closure;
use App\Exceptions\StockInsuficienteException;
use Exception;

class StockDisponible {
    public function handle(array $data, Closure $next) {
        $stockService = new StockService();
        $IdStock = (int) $data['stock_id'];
        $cantidad = (float) $data['monto'];
        $tipo_clase = "App\\Models\\" . $data['movible']['movible_type'];

        if (!class_exists($tipo_clase)) {
            throw new Exception("Tipo de movimiento inválido");
        }

        try {
            $stockService->disponible($IdStock, $cantidad, $tipo_clase, true);
        } catch (StockInsuficienteException $e) {
            throw new StockInsuficienteException("Stock insuficiente para el stock #$IdStock: requerido $cantidad.");
        }

        return $next($data);
    }
}
