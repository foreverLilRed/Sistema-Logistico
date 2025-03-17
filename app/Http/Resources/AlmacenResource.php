<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlmacenResource extends JsonResource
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
            'nombre' => $this->nombre,
            'direccion' => $this->direccion,
            'creacion' => $this->created_at->translatedFormat('j \d\e F, Y - g:i a'),
            'actualizacion' => $this->updated_at->translatedFormat('j \d\e F, Y - g:i a'),
        ];
    }
}
