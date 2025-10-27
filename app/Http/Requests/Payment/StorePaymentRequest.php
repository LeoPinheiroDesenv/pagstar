<?php

namespace App\Http\Requests\Payment;


use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use App\Services\PaymentMethod\PaymentMethodServiceInterface;
use App\Services\Customer\CustomerServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use stdClass;

class StorePaymentRequest extends FormRequest
{
    public stdClass $paymentMethod;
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
        $rules = [
            'value'=>'required|decimal:2',
            'external_id'=>'required|string',
            'idempotence'=>'required|uuid|unique:payments,idempotence',
            'payment_method_id'=>'required|int|',
            'responsible_name'=>'required|string|min:4|max:255',
            'responsible_document'=>'required|string|min:11|max:20',
            'payment_handler_id'=>'required|int',
            'customer_id'=>'required|int',
            'installments'=>'required|int|min:1',
        ];
        $slug = $this->paymentMethod->slug;
        $paymentHandlerSlug = $this->paymentMethod->payment_handler->slug;
        if( $slug == PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD ||
            $slug == PaymentMethodRepositoryInterface::PAYMENT_METHOD_DEBIT_CARD){
            $rules['payment_card'] = 'required';
            $rules['payment_card.card_number'] = 'required|digits:16';
            $rules['payment_card.holder_name'] = 'required|string';
            $rules['payment_card.expiration_date'] = 'required|date_format:m/Y';
            $rules['payment_card.security_code'] = 'required|digits:3';
            $rules['payment_card.brand'] = 'required|string|in:visa,master,amex';
        }
        if($slug == PaymentMethodRepositoryInterface::PAYMENT_METHOD_INVOICE  || $slug ==PaymentMethodRepositoryInterface::PAYMENT_METHOD_PIX){
            $rules['expiration_date'] = 'required|date_format:Y-m-d H:i:s|after:today|after_or_equal:due_date';
            $rules['due_date'] = 'required|date_format:Y-m-d H:i:s|after:today';
        }
        return $rules;
    }

    /**
     * @throws ValidationException
     */
    protected function prepareForValidation(): void
    {
        $toMerge = [];
        $user = auth()->guard('api')->user();
        if($user){
            $customer = $this->getCustomerByUser($user->id);
            if($customer) $toMerge['customer_id'] = $customer->id;
        };

        if($this->payment_method_id)
        {
            $paymentMethod = $this->getPaymentMethod($this->payment_method_id);
            if(!$paymentMethod){
                throw ValidationException::withMessages(['payment_method_id' => __('validation.payment_method_id_not_found')]);
            }
            $paymentHandler = $paymentMethod->payment_handler;
            $toMerge['payment_handler_id'] = $paymentHandler->id;
            $this->paymentMethod = $paymentMethod;
        }
        $this->merge($toMerge);
    }
    private function getPaymentMethod(int $paymentId):?stdClass
    {
        return $this->paymentMethodService->getById($paymentId);
    }
    private function getCustomerByUser(int $userId): ?stdClass
    {
        return $this->customerService->getByUserId($userId);
    }

    public function messages(): array
    {
        return [
            'customer_id.required'=>__("validation.customer_required"),
        ];
    }
}
