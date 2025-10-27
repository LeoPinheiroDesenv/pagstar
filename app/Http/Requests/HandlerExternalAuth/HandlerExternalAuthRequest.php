<?php

namespace App\Http\Requests\HandlerExternalAuth;

use App\Repositories\PaymentHandler\PaymentHandlerRepositoryInterface;
use App\Services\Customer\CustomerServiceInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use stdClass;

class HandlerExternalAuthRequest extends FormRequest
{
    private array $dynamicRules = [

    ];

    public function __construct(
        private readonly CustomerServiceInterface $customerService
    ){}

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'handler_slug' => 'required||in:',
        ];
        if($this->handler_slug){
            $includeRules = $this->dynamicRules[$this->handler_slug];
            $rules = array_merge($rules,$includeRules);
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $toMerge = [];
        $user = auth()->guard('api')->user();
        if($user){
            $customer = $this->getCustomerByUser($user->id);
            if($customer) $toMerge['customer_id'] = $customer->id;
        };
        $this->merge($toMerge);
    }

    private function getCustomerByUser(int $userId): ?stdClass
    {
        return $this->customerService->getByUserId($userId);
    }

}
