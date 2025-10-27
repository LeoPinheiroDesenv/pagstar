<?php

namespace App\Http\Requests\CustomerCredentials;

use App\Services\Customer\CustomerServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerCredentialsRequest extends FormRequest
{
    public function __construct(
        private readonly CustomerServiceInterface $customerService
    ){}

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id'=>'required|int',
            'payment_handler_id'=>'required|int|exists:payment_handlers,id',
            'client_id'=>'required|string|min:3|max:255',
            'client_secret'=>'required|string|min:3|max:255',
            'pix_key'=>'nullable|string|min:3|max:255',
            'certificate'=>'nullable|string|min:10',
            'certificate_key'=>'nullable|string|min:10'
        ];
    }

    protected function prepareForValidation(): void
    {
        $toMerge = [];
        $user = auth()->guard('api')->user();
        if($user){
            $userId =   $user->id;
            $toMerge['user_id'] = $userId;
            $customer = $this->customerService->getByUserId($userId);
            if($customer) $toMerge['customer_id'] = $customer->id;
        }
        $this->merge($toMerge);
    }
}
