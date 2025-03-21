<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DevolucionResource extends JsonResource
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
            'motivo' => $this->motivo,
            'observaciones' => $this->observaciones,
            'fecha_devolucion' => Carbon::parse($this->fecha_devolucion)->translatedFormat('j \d\e F, Y'),
            'reserva' => new ReservaResource($this->reserva),
            'creacion' => $this->created_at->translatedFormat('j \d\e F, Y - g:i a'),
            'actualizacion' => $this->updated_at->translatedFormat('j \d\e F, Y - g:i a'),
        ];
    }
}
