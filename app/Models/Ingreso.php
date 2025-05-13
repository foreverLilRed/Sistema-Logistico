<?php

namespace App\Models;

use App\Interfaces\IMovible;
use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model implements IMovible
{
    protected $table = 'ingresos';
    protected $fillable = ['observacion'];

    public function movimiento(){
        return $this->morphOne(Movimiento::class, 'movible');
    }

    /**
     * Reglas de validación personalizadas para Ingresos.
     */
    public static function rules(): array
    {
        return [
            'observacion' => 'nullable|string|max:255',
        ];
    }

    /**
     * Mensajes de error personalizados en español.
     */
    public static function messages(): array
    {
        return [
            'observacion.string' => 'La observación debe ser un texto.',
            'observacion.max' => 'La observación no puede tener más de 255 caracteres.',
        ];
    }
}
