<?php

namespace App\Repositories\CustomerCredentials;

use App\DTO\CustomerCredentials\Create;
use App\DTO\CustomerCredentials\Index;
use App\DTO\CustomerCredentials\Update;
use App\Models\CustomerCredentials;
use stdClass;

class CustomerCredentialsEloquent implements CustomerCredentialsRepositoryInterface
{
    public function __construct(
        protected CustomerCredentials $model
    ){}

    public function getByCustomer(Index $indexCustomerCredentials): array
    {
        return $this->model->select('id','customer_id','payment_handler_id','client_id','client_secret','pix_key')
            ->with('paymentHandler:id,name,slug')->where('customer_id',$indexCustomerCredentials->customerId)->get()->toArray();
    }

    public function store(Create $createCustomerPaymentMethod): stdClass
    {
        $createCustomerPaymentMethod =[
            "customer_id"=>$createCustomerPaymentMethod->customerId,
            "payment_handler_id"=>$createCustomerPaymentMethod->paymentHandlerId,
            "client_id"=>$createCustomerPaymentMethod->clientId,
            "client_secret"=>$createCustomerPaymentMethod->clientSecret,
            "pix_key"=>$createCustomerPaymentMethod->pixKey,
            "certificate"=>$createCustomerPaymentMethod->certificate,
            "certificate_key"=>$createCustomerPaymentMethod->certificateKey
        ];
        return (object) $this->model->create($createCustomerPaymentMethod)->toArray();
    }


    public function getById(int $id): ?stdClass
    {
        $customerCredentials = $this->model->where('id',$id)->first();
        if($customerCredentials){
            return (object) $customerCredentials->toArray();
        }
        return null;
    }

    public function update(Update $updateCustomer): stdClass
    {
        $id = $updateCustomer->id;
        $updateCustomerCredentials =[
            "payment_handler_id"=>$updateCustomer->paymentHandlerId,
            "client_id"=>$updateCustomer->clientId,
            "client_secret"=>$updateCustomer->clientSecret,
            "pix_key"=>$updateCustomer->pixKey
        ];

        if($updateCustomer->certificate)
            $updateCustomerCredentials['certificate']=$updateCustomer->certificate;
        if($updateCustomer->certificateKey)
            $updateCustomerCredentials['certificate_key']=$updateCustomer->certificateKey;
        $this->model->where('id',$id)->update($updateCustomerCredentials);
        $updatedCustomerCredentials = $this->model->where('id',$id)->first();
        return (object) $updatedCustomerCredentials->toArray();

    }

    public function getByPaymentHandlerId(int $paymentHandlerId,$customerId):stdClass|null
    {
        $customerCredentials = $this->model->where('payment_handler_id',$paymentHandlerId)
            ->where('customer_id',$customerId)
                ->first();
        if($customerCredentials){
            return (object) $customerCredentials->toArray();
        }
        return null;
    }

    public function getClientIdClientSecret(int $customerId, string $slug):stdClass|null
    {

        $customerCredentials = $this->model->select('client_id','client_secret')
        ->where('customer_id',$customerId)->whereHas('paymentHandler', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->first();
        if($customerCredentials){
            return (object) $customerCredentials->toArray();
        }
        return null;
    }

    public function setWebhookSuccess(int $id,bool $status = true):void{
        $this->model->where('id', $id)->update(['webhook_success' => $status]);
    }
}
