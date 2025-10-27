<?php

namespace App\Services\PaymentStatus;

use stdClass;

interface PaymentStatusServiceInterface
{
    public function getAll():array;
    public function findOrFail(int $id):stdClass;
}
