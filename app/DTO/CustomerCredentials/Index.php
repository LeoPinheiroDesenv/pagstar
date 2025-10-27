<?php

namespace App\DTO\CustomerCredentials;
use App\Http\Requests\CustomerCredentials\IndexCustomerCredentialsRequest;

class Index
{
    public function __construct(
        public int $userId,
        public int $customerId,
    ){

    }

    public static function makeFromRequest(IndexCustomerCredentialsRequest $request):self
    {
        return new self(
            $request->user_id,
            $request->customer_id
        );
    }
}
