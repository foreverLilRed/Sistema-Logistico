<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Compra extends Model
{
    protected $table = 'compras';
    protected $fillable = ['tipo_documento', 'numero_documento', 'fecha', 'monto'];
    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }
}
