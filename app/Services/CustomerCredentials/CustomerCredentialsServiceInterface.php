<?php

namespace App\Services\CustomerCredentials;

use App\DTO\CustomerCredentials\{Index,Update};
use stdClass;

interface CustomerCredentialsServiceInterface
{
    public function  getByCustomer(Index $indexCustomerCredentials):array;
    public function getById(int $id): ?stdClass;
    public function  update(Update $updateCustomerCredentials):stdClass;
    public function getClientIdClientSecret(int $customerId, string $slug):stdClass|null;


}
