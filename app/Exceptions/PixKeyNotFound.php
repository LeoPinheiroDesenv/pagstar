<?php

namespace App\Exceptions;

use Exception;

class PixKeyNotFound extends Exception
{
    protected $message = 'Pix key not registered for the customer';
}
