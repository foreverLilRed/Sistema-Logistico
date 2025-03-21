<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompraResource extends JsonResource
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
            'tipo_documento' => $this->tipo_documento,
            'numero_documento' => $this->numero_documento,
            'fecha' => Carbon::parse($this->fecha)->translatedFormat('j \d\e F, Y'),
            'monto' => $this->monto,
            'creacion' => $this->created_at->translatedFormat('j \d\e F, Y - g:i a'),
            'actualizacion' => $this->updated_at->translatedFormat('j \d\e F, Y - g:i a'),
        ];
    }
}
