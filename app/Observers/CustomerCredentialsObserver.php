<?php

namespace App\Observers;

use App\Models\CustomerCredentials;
use App\Services\Webhook\WebhookCustomerServiceInterface;

class CustomerCredentialsObserver
{
    public function __construct(private readonly WebhookCustomerServiceInterface $webhookCustomerService){}

    public function created(CustomerCredentials $customerCredentials): void
    {
        $this->autoConfigureWebHookInHandler($customerCredentials);
    }
    public function updated(CustomerCredentials $customerCredentials): void
    {
        $this->autoConfigureWebHookInHandler($customerCredentials);
    }
    private function autoConfigureWebHookInHandler(CustomerCredentials $customerCredentials):void
    {
        $paymentHandler = $customerCredentials->paymentHandler;
        if($paymentHandler->webhook_auto_config){
            $customerCredentials = (object) $customerCredentials->toArray();
            $this->webhookCustomerService->autoConfigureWebHookInHandler($customerCredentials,$paymentHandler->slug);
        }
    }

}
