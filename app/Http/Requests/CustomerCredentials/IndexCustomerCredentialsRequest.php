<?php

namespace App\Http\Requests\CustomerCredentials;

use App\Services\Customer\CustomerServiceInterface;
use Illuminate\Foundation\Http\FormRequest;

class IndexCustomerCredentialsRequest extends FormRequest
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
            'user_id' => 'required|int|',
            'customer_id'=>'required|int',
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

    public function messages(): array
    {
        return [
            'customer_id.required'=>__("validation.customer_required")
        ];
    }
}
