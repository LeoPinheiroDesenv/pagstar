<?php

namespace App\Services\Customer;

use App\DTO\Customer\Create;
use stdClass;
interface CustomerServiceInterface
{
    public function getAll():array;
    public function store(Create $createCustomerDto): stdClass;
    public function findOrFail(int $id):stdClass;
    public function update(int $id, array $data): stdClass;
    public function delete(int $id):bool;
    public function getByUserId(int $userId): stdClass| null;
}
