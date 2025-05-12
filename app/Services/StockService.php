<?php
namespace App\Services;

use App;
use App\Exceptions\StockInsuficienteException;
use App\Models\Stock;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Container\Container;

class StockService
{
    protected MovimientoService $movimientoService;

    public function __construct()
    {
        $this->movimientoService = new MovimientoService();
    }

    public function getEntradasEnFechas($idStock, $inicio, $fin)
    {
        $stock = Stock::find($idStock);

        return $stock->movimientos()
            ->whereBetween('fecha', [$inicio, $fin])
            ->whereIn('movible_type', $this->movimientoService->ingresos())
            ->sum('monto');
    }

    public function getSalidasEnFechas($idStock, $inicio, $fin)
    {
        $stock = Stock::find($idStock);

        return $stock->movimientos()
            ->whereBetween('fecha', [$inicio, $fin])
            ->whereIn('movible_type', $this->movimientoService->salidas())
            ->sum('monto');
    }

    public function stockTotal($IdStock)
    {
        return $this->stockExterno($IdStock);
    }


    public function stockDisponible($IdStock)
    {
        return $this->stockExterno($IdStock) + $this->stockInterno($IdStock);
    }

    public function stockInterno($IdStock)
    {
        $cantidades = $this->movimientoService->cantidades($IdStock);
        return $cantidades['interna']['positivos'] - $cantidades['interna']['negativos'];
    }

    public function stockExterno($IdStock)
    {
        $cantidades = $this->movimientoService->cantidades($IdStock);
        return $cantidades['externa']['positivos'] - $cantidades['externa']['negativos'];
    }

    public function mayorDemandante($idStock)
    {
        $stock = Stock::find($idStock);

        $registros = $stock->movimientos()
            ->whereIn('movible_type', $this->movimientoService->salidas())
            ->selectRaw('solicitante_id, COUNT(*) as total')
            ->groupBy('solicitante_id')
            ->orderByDesc('total')
            ->first();

        return $registros['solicitante_id'] ?? null;
    }

    public function valor_estimado($stockId)
    {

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

    public function getStockAgotados()
    {
        return
            Stock::all()
                ->filter(function ($stock) {
                    return $this->stockTotal($stock->id) < $stock->stock_minimo;
                })
                ->map(function ($stock) {
                    $stock->disponible = $this->stockTotal($stock->id);
                    return $stock; 
                })
                ->sortBy('disponible')
                ->values()
                ->load('item');
    }

    public function getStockPeligro()
    {
        $agotados = $this->getStockAgotados(); 

        return Stock::all()
            ->filter(function ($stock) {
                $umbral = $stock->stock_minimo * 1.2;
                return $this->stockTotal($stock->id) < $umbral;
            })
            ->map(function ($stock) {
                $stock->disponible = $this->stockTotal($stock->id);
                return $stock; 
            })
            ->diff($agotados)
            ->sortBy('disponible')
            ->values()
            ->load('item'); 
    }
}
