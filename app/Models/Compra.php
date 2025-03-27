<?php

namespace App\Models;

use App\Interfaces\IMovible;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Compra extends Model implements IMovible
{
    protected $table = 'compras';
    protected $fillable = ['tipo_documento', 'numero_documento', 'fecha', 'monto'];

    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }

    /**
     * Reglas de validación personalizadas para Compras.
     */
    public static function rules(): array
    {
        return [
            'tipo_documento' => 'required|string|max:255',
            'numero_documento' => 'required|string|max:50',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:1',
        ];
    }
    /**
     * Mensajes de error personalizados en español.
     */
    public static function messages(): array
    {
        return [
            'tipo_documento.required' => 'El tipo de documento es obligatorio.',
            'tipo_documento.string' => 'El tipo de documento debe ser un texto.',
            'tipo_documento.max' => 'El tipo de documento no puede tener más de 255 caracteres.',
            'numero_documento.required' => 'El número de documento es obligatorio.',
            'numero_documento.string' => 'El número de documento debe ser un texto.',
            'numero_documento.max' => 'El número de documento no puede tener más de 50 caracteres.',
            'fecha.required' => 'La fecha de compra es obligatoria.',
            'fecha.date' => 'La fecha de compra debe ser válida.',
            'monto.required' => 'El monto de la compra es obligatorio.',
            'monto.numeric' => 'El monto de la compra debe ser un número.',
            'monto.min' => 'El monto de la compra debe ser al menos :min.',
        ];
    }
}
