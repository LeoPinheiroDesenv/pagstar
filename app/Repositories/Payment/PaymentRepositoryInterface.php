<?php

namespace App\Repositories\Payment;

use App\DTO\Payment\Create;
use stdClass;

interface PaymentRepositoryInterface
{
    public function store(Create $createPaymentDto): stdClass;
    public function checkIdempotence(string $uuid):bool;
    public function updatePaymentUsingHandlerData(
        int $paymentId,int $paymentStatusId,? string $handlerId = null
    ):stdClass;
    public function update(int $id, array $data): stdClass;
    public function getPaymentDataToCallBack(string $idempotence, string $externalId, int $customerId):? array;
}
