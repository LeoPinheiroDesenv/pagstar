<?php

namespace App\DTO\PaymentHistory;
class Create
{
    public function __construct(
        public string $paymentHandlerResponse,
        public int $paymentId,
        public int $paymentStatusId

    ){

    }

    public static function makeFromArray(array $data):self
    {
        return new self(
            $data['$payment_handler_response'],
            $data['$payment_id'],
            $data['$payment_status_id'],
        );

    }

}
