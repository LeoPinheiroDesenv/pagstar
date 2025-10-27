<?php

namespace App\Repositories\Customer;

use App\DTO\Customer\Create;
use App\Models\Customer;
use stdClass;
use PDOException;
class CustomerEloquent implements CustomerRepositoryInterface
{
    public function __construct(
        protected Customer $model
    ){}

    public function getAll(): array
    {
        return $this->model->all()->toArray();
    }

    public function store(Create $createCustomerDto, int $userId): stdClass
    {
        $createCustomerDto = (array) $createCustomerDto;
        $createCustomerDto['user_id'] = $userId;
        return (object) $this->model->create($createCustomerDto)->toArray();

    }

    public function findOrFail(int $id): stdClass
    {
        return (object) $this->model->findOrFail($id)->toArray();
    }

    public function update(int $id, array $data): stdClass
    {
        return (object) tap($this->model->findOrFail($id))->update($data)->toArray();
    }
    public function delete(int $id):bool
    {
        $wasDeleted = $this->model->findOrFail($id)->delete();
        if (!$wasDeleted) {
            throw new PDOException();
        }
        return $wasDeleted;
    }

    public function getByUserId(int $userId): stdClass | null
    {
        $customer =  $this->model->where('user_id',$userId)->first();
        if($customer) return (object) $customer->toArray();
        return null;
    }
}
