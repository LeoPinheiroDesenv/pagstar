<?php

namespace App\Services\Payment;

use App\DTO\Payment\Create;
use App\DTO\Payment\PaymentCard;
use App\Http\Requests\Payment\StorePaymentRequest;
use stdClass;

interface PaymentServiceInterface
{
    public function store(Create $createPaymentDto, stdClass $paymentMethod,stdClass $requestAllFields): stdClass;
    public function getDataInHandlerService(string $paymentHandlerId,?array $requetContent = null):stdClass;
}
