<?php

namespace App\Services\CustomerCredentials;

use Illuminate\Support\Facades\Storage;
use App\DTO\CustomerCredentials\{Index, Create, Update};
use App\Repositories\CustomerCredentials\CustomerCredentialsRepositoryInterface;
use stdClass;

class CustomerCredentialsService implements CustomerCredentialsServiceInterface
{
    public function __construct(
        protected CustomerCredentialsRepositoryInterface $customerCredentialsRepository
    ){}

    public function getByCustomer(Index $indexCustomerCredentials): array
    {
        return $this->customerCredentialsRepository->getByCustomer($indexCustomerCredentials);
    }

    public function  store(Create $createCustomerCredentials):stdClass
    {
        if ($createCustomerCredentials->certificate) {
            $createCustomerCredentials->certificate = $this->certificateStorage(
                $createCustomerCredentials->certificate,
                $createCustomerCredentials->customerId,
                $createCustomerCredentials->paymentHandlerId,
            );
            $createCustomerCredentials->certificateKey = $this->certificateStorage(
                $createCustomerCredentials->certificateKey,
                $createCustomerCredentials->customerId,
                $createCustomerCredentials->paymentHandlerId,
            );
        }
      
        return $this->customerCredentialsRepository->store($createCustomerCredentials);
    }

    private function certificateStorage($file, int $customerId, int $paymentHandlerId, string $oldFile = null):string {
        if($oldFile){
            Storage::disk('local')->delete('private_certificates/'.$oldFile);
        }
        $originalName = $file->getClientOriginalName();
        $tempFilePath = $file->getPathname();
        $fileExtension = pathinfo($originalName, PATHINFO_EXTENSION);
        $fileName = now()->format('YmdHis') . '_customer_' . $customerId . '_handler_' . $paymentHandlerId . '.' . $fileExtension;
        Storage::disk('local')->putFileAs('private_certificates', $tempFilePath, $fileName, 'private');
        return $fileName;
    }

    public function getById(int $id): ?stdClass
    {
        return $this->customerCredentialsRepository->getById($id);
    }

    public function update(Update $updateCustomerCredentials): stdClass
    {

        if ($updateCustomerCredentials->certificate) {
            $customerCredentials = $this->getById($updateCustomerCredentials->id);
            $oldFile = $customerCredentials->certificate;
            $paymentHandlerId =  $updateCustomerCredentials->paymentHandlerId ?? $customerCredentials->payment_handler_id;

            $updateCustomerCredentials->certificate = $this->certificateStorage(
                $updateCustomerCredentials->certificate,
                $customerCredentials->customer_id,
                $updateCustomerCredentials->paymentHandlerId,
                $oldFile
            );
        }

        if ($updateCustomerCredentials->certificateKey) {
            $customerCredentials = $this->getById($updateCustomerCredentials->id);
            $oldFile = $customerCredentials->certificate;
            $paymentHandlerId =  $updateCustomerCredentials->paymentHandlerId ?? $customerCredentials->payment_handler_id;

            $updateCustomerCredentials->certificate = $this->certificateStorage(
                $updateCustomerCredentials->certificate,
                $customerCredentials->customer_id,
                $updateCustomerCredentials->paymentHandlerId,
                $oldFile
            );
        }

        return $this->customerCredentialsRepository->update($updateCustomerCredentials);
    }

    public function getClientIdClientSecret(int $customerId, string $slug):stdClass|null
    {
        return $this->customerCredentialsRepository->getClientIdClientSecret($customerId,$slug);
    }
}
