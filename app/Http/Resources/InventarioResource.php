<?php

namespace App\Http\Resources;

use App\Services\InventarioService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $stockService = app(InventarioService::class);

        return [
        ];
    }
}
