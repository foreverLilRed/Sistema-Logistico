<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Salida extends Model
{
    protected $table = 'salidas';
    protected $fillable = ['descripcion'];
    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }
}
