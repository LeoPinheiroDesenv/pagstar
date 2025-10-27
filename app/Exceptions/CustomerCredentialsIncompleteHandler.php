<?php

namespace App\Exceptions;

use Exception;

class CustomerCredentialsIncompleteHandler extends Exception
{
    protected $message = 'The customers credential is incomplete to be used on handler service.';
}
