<?php

namespace App\Models;

use App\Interfaces\IMovible;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model implements IMovible
{
    protected $table = 'ventas';
    protected $fillable = ['descripcion'];

    public function movimiento()
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }

    public static function rules(): array
    {
        return [
            'responsable' => 'nullable|string',
        ];
    }

    public static function messages(): array
    {
        return [
            'responsable.string' => 'El responsable tiene un formato invalido.',
        ];
    }

}
