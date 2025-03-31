<?php

namespace App\Rules\Devoluciones;

use App\Exceptions\DevolucionIncompletaExcepction;
use App\Models\Reserva;
use Closure;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DevolucionCompleta{
    public function handle(array $data, Closure $next) {
        try{
            $reserva = Reserva::findOrFail($data['movible']['reserva_id']);
            
            if( $reserva->movimiento->monto != $data['monto'] ){
                throw new DevolucionIncompletaExcepction(
                    "El monto a devolver (".$data['monto'].") no coincide con el reservado (".$reserva->movimiento->monto.")"
                );
            }
        } catch (ModelNotFoundException $e){
            throw new ModelNotFoundException('No se encontro una reserva asociada: '.$e->getMessage());
        }
        return $next($data);
    }
}