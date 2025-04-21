<?php

namespace App\Http\Resources;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\StockService;

class StockResource extends JsonResource
{
    public static $wrap = null;
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $userRepo = app(UserRepositoryInterface::class);
        $stockService = app(StockService::class);

        return [
            'id' => $this->id,
            'item' => new ItemResource($this->item),
            'almacen' => new AlmacenResource($this->almacen),
            'unidad' => new UnidadResource($this->unidad),
            'stock_total' => $stockService->stockTotal($this->id),
            'stock_disponible' => $stockService->stockDisponible($this->id),
            'stock_minimo' => $this->stock_minimo,
            'costo_total' => $this->costoTotal(),
            'costo_unitario' => $this->costoUnitario(),
            'mayor_demandante' => $userRepo->obtener($stockService->mayorDemandante($this->id)),
        ];
    }
}
