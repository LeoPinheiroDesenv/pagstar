<?php

namespace App\Http\Controllers;

use App\Jobs\UpdatePaymentByHandlerId;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use App\Traits\HttpResponse;
use Illuminate\Http\Response;
use App\Http\Requests\Payment\PaymentWebhookRequest;
use Illuminate\Support\Facades\Log;

class WebHookController extends Controller
{
    private array $dynamicPaymentHandlerId =[
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_ONZ=>'txid',
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_PICPAY_WALLET=>'referenceId',
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_PICPAY_PIX=>'id',
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_PAGSTAR=>'id'
    ];
    use HttpResponse;
    public function paymentWebhook(PaymentWebhookRequest $request): Response
    {
        $requestContent = $request->all();
        Log::info("Webhook Receive", $requestContent);
        $paymentHandlerId = null;
        if ($request->has('handler_slug')) {
            $handlerSlug = $request->handler_slug;
            if (isset($this->dynamicPaymentHandlerId[$handlerSlug])) {
                $keyPaymentHandlerId = $this->dynamicPaymentHandlerId[$handlerSlug];
                $paymentHandlerId = $request->get($keyPaymentHandlerId);
            }
        }
        if (is_null($paymentHandlerId)) {
            foreach ($this->dynamicPaymentHandlerId as $handlerInput) {
                if ($request->has($handlerInput)) {
                    $paymentHandlerId = $request->get($handlerInput);
                    break; // Stop on the first found paymentHandlerId
                }
            }
        }

        if (!is_null($paymentHandlerId)) {
            $webhookReceived = ["message" => __('messages.webhook_received')];
            UpdatePaymentByHandlerId::dispatch($paymentHandlerId, $requestContent)->delay(now()->addSecond(30));
            return $this->sendResponse(statusCode: 200, responseData: $webhookReceived);
        }

        $webhookFailed = ["message" => __('messages.webhook_failed')];
        Log::info("Webhook Failed: No valid payment handler ID found", $requestContent);
        return $this->sendResponse(statusCode: 400, responseData: $webhookFailed);
    }
}
