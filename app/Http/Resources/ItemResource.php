<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public static $wrap = null;
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'categoria' => new CategoriaResource($this->categoria),
            'clasificacion' => new ClasificacionResource($this->clasificacion),
            'stocks' => StockResource::collection($this->whenLoaded('stocks')),
            'creacion' => $this->created_at->translatedFormat('j \d\e F, Y - g:i a'),
            'actualizacion' => $this->updated_at->translatedFormat('j \d\e F, Y - g:i a'),
        ];
    }
}
