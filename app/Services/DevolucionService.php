<?php

use App\Services\AbstractMovimientoService;

class DevolucionService extends AbstractMovimientoService{
    protected array $pasosPipeline;

    public function __construct()
    {
        $this->pasosPipeline = [

        ];
    }
}