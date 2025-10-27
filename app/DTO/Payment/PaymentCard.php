<?php

namespace App\DTO\Payment;

class PaymentCard
{
    private string $cardNumber;
    private string $holderName;
    private string $expirationDate;
    private string $securityCode;
    private string $brand;

    public function __construct(
        string $cardNumber,
        string $holderName,
        string $expirationDate,
        string $securityCode,
        string $brand
    ) {
        $this->cardNumber = $cardNumber;
        $this->holderName = $holderName;
        $this->expirationDate = $expirationDate;
        $this->securityCode = $securityCode;
        $this->brand = $brand;
    }

    public static function makeFromArray(array $data):self
    {
        return new self(
            cardNumber: $data['card_number'],
            holderName: $data['holder_name'],
            expirationDate: $data['expiration_date'],
            securityCode:  $data['security_code'],
            brand: $data['brand']
        );
    }

    public function getCardNumber(): string
    {
        return $this->cardNumber;
    }

    public function getHolderName(): string
    {
        return $this->holderName;
    }

    public function getExpirationDate(): string
    {
        return $this->expirationDate;
    }

    public function getSecurityCode(): string
    {
        return $this->securityCode;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

}
