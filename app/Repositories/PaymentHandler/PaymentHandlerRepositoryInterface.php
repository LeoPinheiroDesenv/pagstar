<?php

namespace App\Repositories\PaymentHandler;

interface PaymentHandlerRepositoryInterface
{
    public function getByWebhookSecret(string $webhookSecret);
}
