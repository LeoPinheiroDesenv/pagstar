<?php

namespace App\DTO\CustomerPaymentMethod;
use App\Http\Requests\CustomerPaymentMethod\IndexCustomerPaymentMethodRequest;

class Index
{
    public function __construct(
        public int $userId,
        public int $customerId,
    ){

    }

    public static function makeFromRequest(IndexCustomerPaymentMethodRequest $request):self
    {
        return new self(
            $request->user_id,
            $request->customer_id
        );
    }
}
