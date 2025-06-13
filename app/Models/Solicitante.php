<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitante extends Model
{
    protected $table = 'solicitantes';

    protected $fillable = [
        'tipo', 'area', 'encargado'
    ];

    public function movimientos() {
        return $this->hasMany(Movimiento::class);
    }
}
