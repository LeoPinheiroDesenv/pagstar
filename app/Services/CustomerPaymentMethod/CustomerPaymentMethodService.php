<?php

namespace App\Services\CustomerPaymentMethod;

use App\Repositories\CustomerPaymentMethod\CustomerPaymentMethodRepositoryInterface;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use App\DTO\CustomerPaymentMethod\{Create,Index};

class CustomerPaymentMethodService implements CustomerPaymentMethodServiceInterface
{
    public function __construct(
        protected CustomerPaymentMethodRepositoryInterface $customerPaymentMethodRepository,
        protected PaymentMethodRepositoryInterface $paymentMethodRepository
    ){}

    public function  store(Create $createCustomerPaymentMethod):array
    {
        $this->customerPaymentMethodRepository->deleteByCustomerId($createCustomerPaymentMethod->customerId);
        $this->customerPaymentMethodRepository->store($createCustomerPaymentMethod);
        return $this->customerPaymentMethodRepository->getByCustomer($createCustomerPaymentMethod->customerId);
    }

    public function  getByCustomer(Index $indexCustomerPaymentMethod):array
    {
        return $this->paymentMethodRepository->getByCustomer($indexCustomerPaymentMethod);
    }
}
