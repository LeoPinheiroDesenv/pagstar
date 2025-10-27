<?php

namespace App\DTO\CustomerCredentials;


use App\Http\Requests\CustomerCredentials\StoreCustomerCredentialsRequest;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class Create
{
    public function __construct(
        public int                      $customerId,
        public int                      $paymentHandlerId,
        public string                   $clientId,
        public string                   $clientSecret,
        public string|null              $pixKey,
        public UploadedFile|string|null $certificate,
        public UploadedFile|string|null $certificateKey,
    ){

    }

    public static function makeFromRequest(StoreCustomerCredentialsRequest $request):self
    {
        $certificate = $request->file('certificate');
        $certificateKey = $request->file('certificate_key');
        return new self(
            $request->customer_id,
            $request->payment_handler_id,
            $request->client_id,
            $request->client_secret,
            $request->pix_key,
            $certificate,
            $certificateKey
        );
    }
}
