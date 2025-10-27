<?php

namespace App\Exceptions;

use Exception;

class HandlerServiceAuthenticationFailed extends Exception
{
    protected $message = 'Authentication failed in handler';
}
