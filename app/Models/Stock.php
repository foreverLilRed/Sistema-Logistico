<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{

    protected $fillable = [
        'item_id',
        'almacen_id',
        'unidad_id',
        'stock_minimo'
    ];

    /**
     * Relación con Item
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Relación con Almacén
     */
    public function almacen()
    {
        return $this->belongsTo(Almacen::class);
    }

    /**
     * Relación con Unidad de Medida
     */
    public function unidad()
    {
        return $this->belongsTo(Unidad::class);
    }

    /**
     * Relación con Movimientos
     */
    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function scopeFilter($query, $search){
        if ($search) {
            $query->where('id', $search) // Búsqueda por ID exacto
                ->orWhereHas('item', function ($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('unidad', function ($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('almacen', function ($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%");
                });
        }
    }

    public function costoTotal(){
        return $this->movimientos()
            ->whereHas('movible', function ($query) {
                $query->where('movible_type', Compra::class);
            })
                ->with('movible')
                    ->get()
                        ->sum(fn ($movimiento) => $movimiento->movible->monto);
    }
}
