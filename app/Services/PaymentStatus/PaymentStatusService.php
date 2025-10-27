<?php

namespace App\Services\PaymentStatus;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use stdClass;

class PaymentStatusService implements PaymentStatusServiceInterface
{
    public function __construct(
        protected PaymentStatusRepositoryInterface $paymentStatusRepository
    ){}

    public function getAll(): array
    {
        return $this->paymentStatusRepository->getAll();
    }

    public function findOrFail(int $id): stdClass
    {
        return $this->paymentStatusRepository->findOrFail($id);
    }
}
