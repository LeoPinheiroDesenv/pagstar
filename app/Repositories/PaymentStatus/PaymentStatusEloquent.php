<?php

namespace App\Repositories\PaymentStatus;

use App\Models\PaymentStatus;
use stdClass;

class PaymentStatusEloquent implements PaymentStatusRepositoryInterface
{
    public function __construct(
        protected PaymentStatus $model
    ){}

    public function getAll(): array
    {
        return $this->model->all()->toArray();
    }

    public function findOrFail(int $id): stdClass
    {
        return (object) $this->model->findOrFail($id)->toArray();
    }
}
