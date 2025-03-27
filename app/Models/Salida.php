<?php

namespace App\Models;

use App\Interfaces\IMovible;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Salida extends Model implements IMovible
{
    protected $table = 'salidas';
    protected $fillable = ['descripcion'];
    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }

    public static function rules(): array
    {
        return [
            'descripcion' => 'nullable|string',
        ];
    }

    public static function messages(): array
    {
        return [
            'descripcion.string' => 'La descripcion tiene un formato invalido.',
        ];
    }
}
