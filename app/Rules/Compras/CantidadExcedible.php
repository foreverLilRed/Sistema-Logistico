<?php

namespace App\Rules\Compras;

use Closure;
class CantidadExcedible{
    protected float $limite;

    public function __construct(float $limite = 1000000.0) 
    {
        $this->limite = $limite;
    }

    public function handle(array $data, Closure $next)
    {
        $monto = $data['movible']['monto'];
        if ($monto > $this->limite) {
            throw new \Exception("La cantidad {$monto} excede el límite de {$this->limite}.");
        }

        return $next($data);
    }
}