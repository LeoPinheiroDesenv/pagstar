<?php

namespace App\DTO\CustomerCredentials;


use App\Http\Requests\CustomerCredentials\UpdateCustomerCredentialsRequest;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class Update
{
    public function __construct(
        public int $id,
        public int $paymentHandlerId,
        public string $clientId,
        public string $clientSecret,
        public string|null $pixKey,
        public UploadedFile|string|null $certificate,
        public UploadedFile|string|null $certificateKey,
    ){

    }

    public static function makeFromRequest(UpdateCustomerCredentialsRequest $request):self
    {
        $certificate = $request->file('certificate');
        $certificateKey = $request->file('certificate_key');
        return new self(
            $request->id,
            $request->payment_handler_id,
            $request->client_id,
            $request->client_secret,
            $request->pix_key,
            $certificate,
            $certificateKey
        );
    }
}
