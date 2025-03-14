<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'unidades';
    protected $fillable = ['nombre'];

    public function scopeFilter($query, $search)
    {
        return $query->where('nombre', 'LIKE', "%$search%");
    }
}
