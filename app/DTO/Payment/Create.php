<?php

namespace App\DTO\Payment;

use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;

class Create
{
    public function __construct(
        public float $value,
        public string $externalId,
        public string $idempotence,
        public int $paymentMethodId,
        public int $paymentHandlerId,
        public int $customerId,
        public int $paymentStatusId,
        public string $responsibleName,
        public string $responsibleDocument,
        public int $installments,
        public string|null $instructions,
        public string|null $expirationDate,
        public string|null $dueDate,

    ){

    }

    public static function makeFromArray(array $data):self
    {
        return new self(
            value: $data['value'],
            externalId: $data['external_id'],
            idempotence: $data['idempotence'],
            paymentMethodId: $data['payment_method_id'],
            paymentHandlerId: $data['payment_handler_id'],
            customerId: $data['customer_id'],
            paymentStatusId: $data['payment_status_id'] ?? PaymentStatusRepositoryInterface::GENERATED,
            responsibleName: $data['responsible_name'],
            responsibleDocument: $data['responsible_document'],
            installments: $data['installments'] ?? 1,
            instructions: $data['instructions'] ?? null,
            expirationDate: $data['expiration_date'] ?? null,
            dueDate: $data['due_date'] ?? null,
        );
    }
}
