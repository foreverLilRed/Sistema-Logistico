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

    public static function messages(): array
    {
        return [
            'motivo.required' => 'Debe ingresar un motivo.',
            'motivo.string' => 'El motivo no tiene un formato correcto.',
            'reserva_id.required' => 'La reserva debe ser seleccionada',
            'reserva_id.exists' => 'La reserva no existe en la base de datos',
            'observaciones.string' => 'Las observaciones no tienen un formato adecuado',
            'fecha_devolucion.required' => 'La fecha de devolucion es obligatoria',
            'fecha_devolucion.date' => 'La fecha de devolucion no tiene un formato adecuado'
        ];
    }
}
