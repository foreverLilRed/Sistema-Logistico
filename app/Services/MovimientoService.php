<?php
namespace App\Services;

use App\Exceptions\StockInsuficienteException;
use App\Interfaces\IMovible;
use App\Models\Compra;
use App\Models\Devolucion;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Stock;
use DB;
use Exception;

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

	public function __construct()
	{
		$this->stockService = new StockService();
	}
	public function cantidades(Stock $stock): array
	{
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

	public function crearMovimiento(
        IMovible $movible,
        Stock $stock,
        string $descripcion,
        float $monto,
        string $fecha,
        string $observaciones,
        bool $disponible = true
    ): bool {
        return DB::transaction(function () use ($movible, $stock, $descripcion, $monto, $fecha, $observaciones, $disponible) {
            $this->stockService->disponible($stock, $monto, $disponible);

            $movible->movimiento()->create([
                'stock_id' => $stock->id,
                'descripcion' => $descripcion,
                'monto' => $monto,
                'fecha' => $fecha,
                'observaciones' => $observaciones,
            ]);

            return true;
        });
    }

}


