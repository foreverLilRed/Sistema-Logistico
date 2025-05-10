<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'categoria_id', 'clasificacion_id'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function stocks(){
        return $this->hasMany(Stock::class);
    }
    public function scopeFilter($query, $search)
    {
        if ($search) {
            $query->where('nombre', 'LIKE', "%{$search}%")
                ->orWhere('descripcion', 'LIKE', "%{$search}%");
        }
    }

    public function clasificacion(){
        return $this->belongsTo(Clasificacion::class);
    }

}
