<?php

namespace App\Services\PaymentMethod;

use stdClass;

interface PaymentMethodServiceInterface
{

    public function getAll():array;
    public function checkIdsExists(array $id): bool;
    public function getById(int $id):?stdClass;
    public function allPaymentMethodTransparent(array $id):bool;
    public function allPaymentMethodDiffType(array $id):bool;
}
