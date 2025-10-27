<?php

namespace App\Exceptions;

use Exception;

class CustomerCredentialsNotFound extends Exception
{
    protected $message = 'Customer Credentials not found';
}
