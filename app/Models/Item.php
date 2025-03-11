<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'description', 'categoria_id'];

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

}
