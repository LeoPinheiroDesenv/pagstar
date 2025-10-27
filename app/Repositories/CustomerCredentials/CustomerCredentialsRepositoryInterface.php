<?php

namespace App\Repositories\CustomerCredentials;

use App\DTO\CustomerCredentials\{Index, Create, Update};
use stdClass;

interface CustomerCredentialsRepositoryInterface
{
    public function  getByCustomer(Index $indexCustomerCredentials):array;
    public function store(Create $createCustomerPaymentMethod):stdClass;
    public function getById(int $id): ?stdClass;
    public function update(Update $updateCustomerCredentials): stdClass;
    public function getByPaymentHandlerId(int $paymentHandlerId,$customerId):stdClass|null;
    public function getClientIdClientSecret(int $customerId, string $slug):stdClass|null;
    public function setWebhookSuccess(int $id,bool $status = true):void;

}
