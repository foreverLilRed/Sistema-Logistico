<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ComprobanteResource extends JsonResource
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
            'cantidad' => $this->movimiento->monto,
            'total' => $this->monto,
            'item' => $this->movimiento->stock->item->nombre,
            'unidad' => $this->movimiento->stock->unidad->nombre,
        ];
    }
}
