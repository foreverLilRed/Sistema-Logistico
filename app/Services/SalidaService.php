<?php

namespace App\Services;

use App\Rules\StockDisponible;


class SalidaService extends AbstractMovimientoService{
    public function __construct()
    {
        parent::__construct(); 
    }
}