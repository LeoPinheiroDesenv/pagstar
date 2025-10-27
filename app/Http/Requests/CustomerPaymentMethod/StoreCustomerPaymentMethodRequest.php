<?php

namespace App\Http\Requests\CustomerPaymentMethod;


use App\Services\Customer\CustomerServiceInterface;
use App\Services\PaymentMethod\PaymentMethodServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use stdClass;

class StoreCustomerPaymentMethodRequest extends FormRequest
{
    public function __construct(
        private readonly PaymentMethodServiceInterface $paymentMethodService,
        private readonly CustomerServiceInterface $customerService
    ){}

    public function authorize(): bool
    {
       return true;
    }

    public function rules(): array
    {
        return [
            'payment_method'=>'required|array|',
            'payment_method.*'=>'size:1',
            'payment_method.*.id'=>'required|int',
            'valid_ids'=>'required|boolean|accepted|',
            'all_payment_method_has_transparent'=>'required|boolean|accepted',
            'all_payment_method_diff'=>'required|boolean|accepted',
            'user_id' => 'required|int|',
            'customer_id'=>'required|int',
        ];
    }
    protected function prepareForValidation(): void
    {
        $toMerge = [];
        $user = auth()->guard('api')->user();
        $ids = $this->input('payment_method.*.id');
        if($ids){
            $toMerge['all_payment_method_has_transparent'] = $this->allPaymentMethodTransparent($ids);
            $toMerge['all_payment_method_diff'] = $this->allPaymentMethodDiffType($ids);
            $toMerge['valid_ids'] = $this->checkIfIdsExist($ids);
        }

        if($user){
            $toMerge['user_id'] =   $user->id;
            $customer = $this->getCustomerByUser($user->id);
            if($customer) $toMerge['customer_id'] = $customer->id;
        }
        $this->merge($toMerge);
    }
    private function allPaymentMethodTransparent($ids):bool
    {
       if(count($ids) == 1){
            return true;
       }
        return $this->paymentMethodService->allPaymentMethodTransparent($ids);
    }
    private function  allPaymentMethodDiffType($ids):bool
    {
        if(count($ids) == 1){
            return true;
        }
        return $this->paymentMethodService->allPaymentMethodDiffType($ids);
    }

    private function checkIfIdsExist($ids): bool
    {
        return $this->paymentMethodService->checkIdsExists($ids);
    }
    private function getCustomerByUser(int $userId): ?stdClass
    {
        return $this->customerService->getByUserId($userId);
    }

    public function messages(): array
    {
        return [
            'valid_ids.accepted'=>__("validation.ids_not_exists"),
            'all_payment_method_has_transparent.accepted'=>__("validation.all_payment_method_has_transparent"),
            'all_payment_method_diff.accepted'=>__("validation.all_payment_method_diff"),
            'customer_id.required'=>__("validation.customer_required")
        ];
    }
}
