<?php

namespace App\Exceptions;

use Exception;

class GTHApiException extends Exception
{
    public function __construct($message = "Error el recuperar los datos del servicio externo de GTH", $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

}
