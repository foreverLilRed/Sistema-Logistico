<?php

namespace App\Services;

use App\Rules\Devoluciones\DevolucionCompleta;
use App\Rules\Devoluciones\ExistenciaReserva;
use App\Services\AbstractMovimientoService;

class DevolucionService extends AbstractMovimientoService{
    public function __construct()
    {
        parent::__construct(); 
        $this->pasosPipeline[] = new ExistenciaReserva();
        $this->pasosPipeline[] = new DevolucionCompleta();
    }
}