<?php

namespace App\Exceptions;

use Exception;

class DevolucionIncompletaExcepction extends Exception
{
    public function __construct($message = "El monto devuelto no coincide con el reservado", $code = 400)
    {
        parent::__construct($message, $code);
    }
}
