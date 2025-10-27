<?php

namespace App\Services\CustomerPaymentMethod;

use App\DTO\CustomerPaymentMethod\Create;
use App\DTO\CustomerPaymentMethod\Index;

interface CustomerPaymentMethodServiceInterface
{
    public function  store(Create $createCustomerPaymentMethod):array;
    public function  getByCustomer(Index $indexCustomerPaymentMethod):array;
}
