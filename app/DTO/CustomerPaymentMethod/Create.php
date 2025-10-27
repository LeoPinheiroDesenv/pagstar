<?php

namespace App\DTO\CustomerPaymentMethod;
use App\Http\Requests\CustomerPaymentMethod\StoreCustomerPaymentMethodRequest;

class Create
{
    public function __construct(
        public array $paymentMethodId,
        public int $userId,
        public int $customerId,
    ){

    }

    public static function makeFromRequest(StoreCustomerPaymentMethodRequest $request):self
    {
        $ids = array_column($request->get('payment_method'), 'id');
        return new self(
            $ids,
            $request->user_id,
            $request->customer_id
        );
    }
}
