<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'item' => new ItemResource($this->item),
            'almacen' => new AlmacenResource($this->almacen),
            'unidad' => new UnidadResource($this->unidad),
            'stock_minimo' => $this->stock_minimo
        ];
    }
}
