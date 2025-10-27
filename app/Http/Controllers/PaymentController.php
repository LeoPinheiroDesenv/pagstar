<?php

namespace App\Http\Controllers;

use App\DTO\Payment\Create;
use App\DTO\Payment\PaymentCard;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Jobs\ProcessPayment;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use App\Services\Payment\PaymentServiceInterface;
use App\Traits\HttpResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;


class PaymentController extends Controller
{
    use HttpResponse;

    public function __construct(
        private readonly PaymentServiceInterface $paymentService
    )
    {}
    public function store(StorePaymentRequest $request): Response
    {

        $createPaymentDto = Create::makeFromArray($request->all());
        $paymentMethod = $request->paymentMethod;
        $paymentMethodName = $paymentMethod->slug;

        $paymentReceived = ["message"=>__('messages.in_process')];
        if( $paymentMethodName <> PaymentMethodRepositoryInterface::PAYMENT_METHOD_INVOICE &&
            $paymentMethodName <> PaymentMethodRepositoryInterface::PAYMENT_METHOD_PIX &&
            $paymentMethodName <> PaymentMethodRepositoryInterface::PAYMENT_METHOD_WITH_HANDLER_INTERFACE){
            ProcessPayment::dispatch($createPaymentDto,$paymentMethod,  (object) $request->all())->delay(now()->addSecond(30));
            return $this->sendResponse(statusCode:202,responseData:$paymentReceived);
        }

        $paymentData = $this->paymentService->store($createPaymentDto,$paymentMethod,  (object) $request->all());
        return $this->sendResponse(statusCode:200,responseData:$paymentData);
    }

    public function show($id): Response
    {
        $payment = $this->paymentService->findOrFail($id);
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$payment);
    }
}
