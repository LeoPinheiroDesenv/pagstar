<?php

namespace App\Services\Customer;

use App\Repositories\Customer\CustomerRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\DTO\Customer\Create;
use App\Models\User;
use stdClass;

class CustomerService implements CustomerServiceInterface
{
    public function __construct(
        protected CustomerRepositoryInterface $customerRepository
    ){}

    public function getAll(): array
    {
        return $this->customerRepository->getAll();
    }

    public function store(Create $createCustomerDto): stdClass
    {
        $user = User::create([
            'name' => $createCustomerDto->name,
            'email' => $createCustomerDto->email,
            'password' => Hash::make($createCustomerDto->password),
        ]);
        return $this->customerRepository->store($createCustomerDto,$user->id);
    }

    public function findOrFail(int $id):stdClass
    {
        return $this->customerRepository->findOrFail($id);
    }

    public function update(int $id, array $data): stdClass
    {
        return $this->customerRepository->update($id,$data);
    }

    public function delete(int $id):bool
    {
        return $this->customerRepository->delete($id);
    }

    public function getByUserId(int $userId): stdClass| null
    {
        return $this->customerRepository->getByUserId($userId);
    }
}
