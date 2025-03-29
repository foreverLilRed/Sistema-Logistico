<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    protected $table = 'almacenes';
    protected $fillable = ['nombre', 'direccion'];

    public function stocks(){
        return $this->hasMany(Stock::class);
    }

    public function scopeFilter($query, $search)
    {
        if ($search) {
            return $query->where('nombre', 'like', '%'.$search.'%')
                ->orWhere('direccion', 'like', '%'.$search.'%');
        }
    }
}
