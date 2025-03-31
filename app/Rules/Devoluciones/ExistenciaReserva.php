<?php

namespace App\Rules\Devoluciones;

use App\Models\Reserva;
use Closure;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ExistenciaReserva{
    public function handle(array $data, Closure $next) {
        try{
            Reserva::findOrFail($data['movible']['reserva_id']);
        } catch (ModelNotFoundException $e){
            throw new ModelNotFoundException('No se encontro una reserva asociada: '.$e->getMessage());
        }
        return $next($data);
    }
}