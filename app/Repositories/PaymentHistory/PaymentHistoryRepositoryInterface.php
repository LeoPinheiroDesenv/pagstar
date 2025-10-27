<?php

namespace App\Repositories\PaymentHistory;

use App\DTO\PaymentHistory\Create;
use stdClass;

interface PaymentHistoryRepositoryInterface
{
    public function store(Create $createPaymentDto): stdClass;
}
