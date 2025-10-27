<?php

namespace App\Repositories\Payment;

use App\DTO\Payment\Create;
use App\Models\Payment;
use stdClass;

class PaymentEloquent implements PaymentRepositoryInterface
{
    public function __construct(
        protected Payment $model
    ){}

    public function store(Create $createPaymentDto): stdClass
    {
        $createPayment = [
            'value'=>$createPaymentDto->value,
            'external_id'=>$createPaymentDto->externalId,
            'idempotence'=>$createPaymentDto->idempotence,
            'payment_method_id'=>$createPaymentDto->paymentMethodId,
            'payment_handler_id'=>$createPaymentDto->paymentHandlerId,
            'customer_id'=>$createPaymentDto->customerId,
            'payment_status_id'=>$createPaymentDto->paymentStatusId,
            'responsible_name'=>$createPaymentDto->responsibleName,
            'responsible_document'=>$createPaymentDto->responsibleDocument,
            'installments'=>$createPaymentDto->installments,
            'expiration_date'=>$createPaymentDto->expirationDate,
             'due_date'=>$createPaymentDto->dueDate
        ];
        return (object) $this->model->create($createPayment)->toArray();
    }

    public function checkIdempotence(string $uuid): bool
    {
      return $this->model->where('idempotence',$uuid)->exists();
    }

    public function updatePaymentUsingHandlerData(int $paymentId, int $paymentStatusId, ?string $handlerId = null, ?string $paymentKey = null): stdClass
    {
        $payment = $this->model::findOrFail($paymentId);
        $payment->payment_status_id = $paymentStatusId;
        if (!is_null($handlerId))  $payment->handler_id = $handlerId;
        if (!is_null($paymentKey))  $payment->payment_key = $paymentKey;
        $payment->save();
        return (object) $payment->toArray();
    }

    public function update(int $id, array $data): stdClass
    {
        return (object) tap($this->model->findOrFail($id))->update($data)->toArray();
    }

    public function getPaymentDataToCallBack(string $idempotence, string $externalId, int $customerId):? array
    {
        $payment =  $this->model->where('idempotence',$idempotence)
                ->where('external_id',$externalId)->where('customer_id',$customerId)
                ->with(
                    [
                        'paymentMethod:id,name,slug,transparent',
                        'paymentHandler:id,name,slug',
                        'customer:id,name,url',
                        'paymentStatus:id,name'
                    ]
                )->first();
        if($payment) return $payment->toArray();
        return null;
    }

    public function getByHandlerId(string $handlerId):?stdClass
    {
        $payment = $this->model->where('handler_id',$handlerId)->with('paymentHandler')->first();
        if($payment){
            $paymentHandler = (object) $payment->paymentHandler->toArray();
            $payment =  (object) $payment->toArray();
            $payment->payment_handler = $paymentHandler;
            return $payment;
        }
        return null;
    }

    public function findOrFail(int $id): stdClass
    {
        $payment =  $this->model->with(
            [
                'paymentMethod:id,name,slug,transparent',
                'paymentHandler:id,name,slug',
                'customer:id,name,url',
                'paymentStatus:id,name'
            ]
        )->findOrFail($id);
        return (object) $payment->toArray();
    }
}
