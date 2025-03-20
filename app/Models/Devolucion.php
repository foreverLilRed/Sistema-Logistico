<?php

namespace App\Models;

use App\Interfaces\IMovible;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Devolucion extends Model implements IMovible
{
    protected $table = 'devoluciones';
    protected $fillable = ['motivo', 'reserva_id', 'observaciones', 'fecha_devolucion'];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }

    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }

    public static function rules(): array
    {
        return [
            'motivo' => 'required|string',
            'reserva_id' => 'required|exists:reservas,id',
            'observaciones' => 'nullable|string',
            'fecha_devolucion' => 'required|date'
        ];
    }
}
