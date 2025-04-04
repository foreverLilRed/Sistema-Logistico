<?php

namespace App\Http\Resources;

use App\Models\Compra;
use App\Models\Devolucion;
use App\Models\Reserva;
use App\Models\Salida;
use App\Repositories\UserRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovimientoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $movible = $this->resolveMovible($request);
    
        return [
            'id' => $this->id,
            'stock' => new StockResource($this->stock),
            'movible' => $movible ? array_merge($movible, ['tipo' => class_basename($this->movible)]) : null,
            'solicitante' => new SolicitanteResource($this->solicitante),
            'monto' => $this->monto,
            'fecha' => Carbon::parse($this->fecha)->translatedFormat('j \d\e F, Y'),
            'observaciones' => $this->observaciones,
            'creacion' => $this->created_at->translatedFormat('j \d\e F, Y - g:i a'),
            'actualizacion' => $this->updated_at->translatedFormat('j \d\e F, Y - g:i a')
        ];
    }
    
    private function resolveMovible(Request $request)
    {
        if (!$this->movible) {
            return null;
        }
    
        $resource = match (get_class($this->movible)) {
            Compra::class => new CompraResource($this->movible),
            Devolucion::class => new DevolucionResource($this->movible),
            Salida::class => new SalidaResource($this->movible),
            Reserva::class => new ReservaResource($this->movible),
            default => $this->movible,
        };
    
        return $resource instanceof JsonResource ? $resource->toArray($request) : (array) $resource;
    }
    
}
