<?php

namespace App\Exceptions;

use Exception;

class ReporteVacioException extends Exception
{
    public function __construct($message = "No hay datos para mostrar en el reporte.")
    {
        parent::__construct($message);
    }
}
