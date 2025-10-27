<?php

namespace App\Jobs;

use App\Services\Payment\PaymentServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdatePaymentByHandlerId implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $handlerId,public ?array $requestContent = null)
    {}

    public function handle(PaymentServiceInterface $paymentService): void
    {

        $createdPayment = $paymentService->getDataInHandlerService($this->handlerId,$this->requestContent);
        dispatch(
            new PaymentProcessedNotification(
                $createdPayment->idempotence,
                $createdPayment->external_id,
                $createdPayment->customer_id
            )
        )->delay(now()->addSecond(30));
    }
}
