<?php

namespace App\Jobs;

use App\DTO\Payment\Create;
use App\DTO\Payment\PaymentCard;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Services\Payment\PaymentServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use stdClass;

class ProcessPayment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly Create   $createPaymentDto,
        private readonly stdClass $paymentMethod,
        private readonly stdClass $requestAllFields
    )
    {}

    public function handle(PaymentServiceInterface $paymentService)
    {

        $paymentService->store($this->createPaymentDto,$this->paymentMethod,$this->requestAllFields);
        dispatch(
            new PaymentProcessedNotification(
                $this->createPaymentDto->idempotence,
                $this->createPaymentDto->externalId,
                $this->createPaymentDto->customerId
            )
        )->delay(now()->addSecond(30));
    }
}
