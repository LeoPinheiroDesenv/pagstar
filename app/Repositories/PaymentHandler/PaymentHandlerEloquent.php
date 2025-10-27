<?php

namespace App\Repositories\PaymentHandler;

use App\Models\PaymentHandler;

class PaymentHandlerEloquent implements PaymentHandlerRepositoryInterface
{
    public function __construct(
        protected PaymentHandler $model
    ){}
    public function getByWebhookSecret(string $webhookSecret)
    {
        $handler =  $this->model->where('webhook_secret',$webhookSecret)->first();
        if($handler) return (object) $handler->toArray();
        return null;
    }
}
