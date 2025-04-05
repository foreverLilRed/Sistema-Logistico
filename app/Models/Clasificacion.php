<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clasificacion extends Model
{
    protected $table = 'clasificaciones';
    protected $fillable = [
        'nombre',
    ];

    public function scopeFilter($query, $search)
    {
        if ($search) {
            return $query->where('nombre', 'like', "%$search%");
        }
        return $query;
    }
}
