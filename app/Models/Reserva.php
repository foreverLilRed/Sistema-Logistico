<?php

namespace App\Models;

use App\Interfaces\IMovible;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Reserva extends Model implements IMovible
{
    protected $table = 'reservas';
    protected $fillable = ['nombre', 'fecha'];
    public function movimiento(): MorphOne
    {
        return $this->morphOne(Movimiento::class, 'movible');
    }

    public function scopeFilter($query, $search){
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%");
                
                if (is_numeric($search)) {
                    $q->orWhere('id', $search);
                }
            });
        }
    }
    


    protected $casts = [
        'fecha' => 'date', 
    ];

    public static function rules(): array
    {
        return [
            'nombre' => 'required|string',
            'fecha' => 'required|date'
        ];
    }

    public static function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del empleado es obligatorio.',
            'nombre.string' => 'El nombre no tiene el formato adecuado.',
            'fecha.required' => 'La fecha es obligatoria',
            'fecha.date' => 'La fecha no tiene el formato adecuado'
        ];
    }
}
