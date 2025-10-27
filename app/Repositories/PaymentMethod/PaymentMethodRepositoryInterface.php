<?php

namespace App\Repositories\PaymentMethod;

use App\DTO\CustomerPaymentMethod\Index;
use stdClass;

interface PaymentMethodRepositoryInterface
{

    const PAYMENT_METHOD_CREDIT_CARD = 'credit';
    const PAYMENT_METHOD_DEBIT_CARD = 'debit';
    const PAYMENT_METHOD_INVOICE = 'invoice';
    const PAYMENT_METHOD_PIX = 'pix';
    const PAYMENT_METHOD_WITH_HANDLER_INTERFACE = 'interface';

    public function getAll():array;
    public function countExistingIds(array $id):int;
    public function allPaymentMethodTransparent(array $id):bool;
    public function allPaymentMethodDiffType(array $id):bool;
    public function  getByCustomer(Index $indexCustomerPaymentMethod):array;
    public function getById(int $id):?stdClass;
}
