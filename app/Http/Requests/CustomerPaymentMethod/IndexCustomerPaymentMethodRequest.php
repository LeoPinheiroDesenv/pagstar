<?php /** @noinspection ALL */

/** @noinspection PhpMissingParentConstructorInspection */

namespace App\Http\Requests\CustomerPaymentMethod;
use App\Services\Customer\CustomerServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use stdClass;

class IndexCustomerPaymentMethodRequest extends FormRequest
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
            $toMerge['user_id'] =   $user->id;
            $customer = $this->getCustomerByUser($user->id);
            if($customer) $toMerge['customer_id'] = $customer->id;
        }
        $this->merge($toMerge);
    }

    private function getCustomerByUser(int $userId): ?stdClass
    {
        return $this->customerService->getByUserId($userId);
    }

    public function messages(): array
    {
        return [
            'customer_id.required'=>__("validation.customer_required")
        ];
    }


}
