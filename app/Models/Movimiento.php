<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Movimiento extends Model
{
    protected $table = 'movimientos';
    protected $fillable = ['stock_id', 'movible_id', 'movible_type', 'descripcion', 'monto', 'fecha', 'observaciones'];

    public function movible(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Relación con el stock.
     */
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}
