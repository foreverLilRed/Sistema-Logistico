<?php

namespace App\Services;

use App\Rules\Compras\CantidadExcedible;

class CompraService extends AbstractMovimientoService{
    
    public function __construct()
    {
        parent::__construct(); 

        $this->pasosPipeline[] = new CantidadExcedible();
    }
}














