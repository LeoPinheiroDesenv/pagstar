<?php

namespace App\Http\Requests\CustomerCredentials;

use App\Services\Customer\CustomerServiceInterface;
use App\Services\CustomerCredentials\CustomerCredentialsServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use stdClass;

class UpdateCustomerCredentialsRequest extends FormRequest
{

    private stdClass|null $customerCredentials = null;
    private int $customerId;

    public function __construct(
        private readonly CustomerServiceInterface $customerService,
        private readonly CustomerCredentialsServiceInterface $customerCredentialsService
    ){}

    public function authorize(): bool
    {
        $authorize = true;
        if($this->customerCredentials){
            if($this->customerCredentials->customer_id == $this->customerId) $authorize = true;
        }
        return $authorize;
    }


    public function rules(): array
    {
        return [
            'customer_credential'=>'required',
            'payment_handler_id'=>'required|int|exists:payment_handlers,id',
            'client_id'=>'required|string|min:3|max:255',
            'client_secret'=>'required|string|min:3|max:255',
            'pix_key'=>'nullable|string|min:3|max:255',
            'certificate'=>'nullable|file|mimetypes:text/plain',
            'certificate_key'=>'nullable|file|mimetypes:text/plain'
        ];
    }

    protected function prepareForValidation(): void
    {
        $toMerge = [];
        $user = auth()->guard('api')->user();
        $id =  $this->route('customers_credential');
        $toMerge['id'] = $id;
        $customerCredentials = $this->customerCredentialsService->getById($id);
        if($customerCredentials) $toMerge['customer_credential'] = true;
        if($user){
            $userId =   $user->id;
            $customer = $this->customerService->getByUserId($userId);
            $this->customerId = $customer->id;

        }
        $this->merge($toMerge);
    }

    public function messages(): array
    {
        return [
            'customer_credential.required'=>__("validation.not_found")
        ];
    }
}
