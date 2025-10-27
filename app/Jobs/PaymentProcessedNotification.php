<?php

namespace App\Jobs;

use App\DTO\Payment\Create;
use App\DTO\Payment\PaymentCard;
use App\Services\Webhook\WebhookCustomerServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PaymentProcessedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $idempotence,
        private readonly string $externalId,
        private readonly int $customerId
    )
    {}

    /**
     * Execute the job.
     */
    public function handle(WebhookCustomerServiceInterface $callbackCustomerService): void
    {
        $callbackCustomerService->notifyCustomerPayment($this->idempotence,$this->externalId,$this->customerId);
    }
}
