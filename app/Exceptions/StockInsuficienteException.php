<?php

namespace App\Exceptions;

use Exception;

class StockInsuficienteException extends Exception
{
    public function __construct($message = "Stock insuficiente", $code = 400)
    {
        parent::__construct($message, $code);
    }
}
