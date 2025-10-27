<?php

namespace App\Services\PaymentMethod;

use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use stdClass;

class PaymentMethodService implements PaymentMethodServiceInterface
{
    public function __construct(
        protected PaymentMethodRepositoryInterface $paymentMethodRepository
    ){}

    public function getAll(): array
    {
        return $this->paymentMethodRepository->getAll();
    }

    public function checkIdsExists(array $id): bool
    {
        $totalExpected = count($id);
        $totalExists =  $this->paymentMethodRepository->countExistingIds($id);
        return $totalExpected == $totalExists;
    }

    public function allPaymentMethodTransparent(array $id):bool
    {
        return $this->paymentMethodRepository->allPaymentMethodTransparent($id);
    }
    public function allPaymentMethodDiffType(array $id):bool
    {
        return $this->paymentMethodRepository->allPaymentMethodDiffType($id);
    }

    public function getById(int $id): ?stdClass
    {
        return $this->paymentMethodRepository->getById($id);
    }
}
