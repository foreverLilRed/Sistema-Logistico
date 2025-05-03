<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Movimiento extends Model
{
    protected $table = 'movimientos';
    protected $fillable = ['stock_id', 'movible_id', 'movible_type', 'solicitante_id', 'monto', 'fecha', 'observaciones'];

    public function movible(): MorphTo
    {
        return $this->morphTo();
    }

    public function solicitante(){
        return $this->belongsTo(Solicitante::class);
    }
    /**
     * Relación con el stock.
     */
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }

    public function scopeFilter($query, $search)
    {
        if (is_array($search)) {
            if (isset($search['inicio'])) {
                $query->whereDate('fecha', '>', $search['inicio']);
            }
    
            if (isset($search['fin'])) {
                $query->whereDate('fecha', '<', $search['fin']);
            }
        } else if ($search) {
            $query->where('stock_id', $search)
                ->orWhereHas('stock.item', function ($q) use ($search) {
                    $q->where('nombre', 'like', "%$search%");
                })
                ->orWhereHas('stock.unidad', function ($q) use ($search) {
                    $q->where('nombre', 'like', "%$search%");
                });
        }
    }
    

}
