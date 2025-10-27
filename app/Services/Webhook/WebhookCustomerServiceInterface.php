<?php

namespace App\Services\Webhook;

use stdClass;

interface WebhookCustomerServiceInterface
{
    public function notifyCustomerPayment(string $idempotence, string $externalId, int $customerId): void;
    public function autoConfigureWebHookInHandler(stdClass $customerCredentials,string $paymentHandlerSlug): void;
}
