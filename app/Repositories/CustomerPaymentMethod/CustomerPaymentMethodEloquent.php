<?php

namespace App\Repositories\CustomerPaymentMethod;



use App\DTO\CustomerPaymentMethod\Create;
use App\Models\CustomerPaymentMethod;

class CustomerPaymentMethodEloquent implements CustomerPaymentMethodRepositoryInterface
{

    public function __construct(
        protected CustomerPaymentMethod $model
    ){}

    public function getByCustomer(int $customerId): array
    {
        return $this->model->where('customer_id',$customerId)->with('paymentMethod:id,name,slug')->get()->toArray();
    }

    public function deleteByCustomerId(int $customerId):bool
    {
        return $this->model->where('customer_id',$customerId)->delete();

    }

    public function store(Create $createCustomerPaymentMethod):bool
    {
        $ids = $createCustomerPaymentMethod->paymentMethodId;
        $data =[];
        foreach ($ids as $paymentMethodId){
            $data[] = [
                'payment_method_id'=>$paymentMethodId,
                'customer_id'=>$createCustomerPaymentMethod->customerId,
                'created_at'=>now(),
                'updated_at'=>now()
            ];
        }
        return $this->model->insert($data);
    }
}
