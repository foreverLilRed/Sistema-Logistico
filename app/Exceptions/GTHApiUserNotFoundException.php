<?php

namespace App\Exceptions;

class GTHApiUserNotFoundException extends GTHApiException
{
    public function __construct($message = "El usuario no fue encontrado en el servicio externo de GTH", $code = 0, \Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
