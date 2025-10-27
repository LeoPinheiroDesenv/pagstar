<?php

namespace App\DTO\Customer;

use App\Http\Requests\Customer\StoreCustomerRequest;

class Create
{
    public function __construct(
        public string $name,
        public string $url,
        public string $email,
        public string $password,
    ){

    }

    public static function makeFromRequest(StoreCustomerRequest $request):self
    {
        return new self(
            $request->name,
            $request->url,
            $request->email,
            $request->password
        );
    }
}
