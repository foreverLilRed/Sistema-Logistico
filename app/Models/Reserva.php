<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Reserva extends Model
{
    protected $table = 'reservas';
    protected $fillable = ['nombre', 'fecha'];
    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }
}
