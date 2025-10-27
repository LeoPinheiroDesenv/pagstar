<?php

namespace App\Repositories\PaymentHistory;

use App\DTO\PaymentHistory\Create;
use App\Models\PaymentHistory;
use stdClass;

class PaymentHistoryEloquent implements PaymentHistoryRepositoryInterface
{
    public function __construct(
        protected PaymentHistory $model
    ){}

    public function store(Create $createPaymentHistoryDto): stdClass
    {
        $createPaymentHistory = [
            'payment_handler_response'=>$createPaymentHistoryDto->paymentHandlerResponse,
            'payment_id'=>$createPaymentHistoryDto->paymentId,
            'payment_status_id'=>$createPaymentHistoryDto->paymentStatusId,
        ];
        return (object) $this->model->create($createPaymentHistory)->toArray();
    }
}
