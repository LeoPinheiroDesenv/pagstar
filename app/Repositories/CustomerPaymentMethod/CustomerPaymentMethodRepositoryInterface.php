<?php

namespace App\Repositories\CustomerPaymentMethod;

use App\DTO\CustomerPaymentMethod\Create;

interface CustomerPaymentMethodRepositoryInterface
{
    public function getByCustomer(int $customerId): array;
    public function deleteByCustomerId(int $customerId):bool;
    public function store(Create $createCustomerPaymentMethod):bool;
}
