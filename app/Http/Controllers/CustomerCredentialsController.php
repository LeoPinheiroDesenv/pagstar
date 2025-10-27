<?php

namespace App\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use App\Services\CustomerCredentials\CustomerCredentialsServiceInterface;
use App\Http\Requests\CustomerCredentials\{
    IndexCustomerCredentialsRequest,
    StoreCustomerCredentialsRequest,
    UpdateCustomerCredentialsRequest
};
use App\DTO\CustomerCredentials\{
    Create,
    Index,
    Update
};

class CustomerCredentialsController extends Controller
{
    use HttpResponse;
    public function __construct(
        protected CustomerCredentialsServiceInterface $customerCredentialsService
    ){}

    public function index(IndexCustomerCredentialsRequest $request): Response
    {
        $customerPaymentMethod = $this->customerCredentialsService->getByCustomer(
            Index::makeFromRequest($request)
        );
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customerPaymentMethod);
    }

    public function store(StoreCustomerCredentialsRequest $request): Response
    {
        
        $customerPaymentMethod = $this->customerCredentialsService->store(
            Create::makeFromRequest($request)
        );
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customerPaymentMethod);
    }

    public function update(UpdateCustomerCredentialsRequest $request): Response
    {
        $customerPaymentMethod = $this->customerCredentialsService->update(
            Update::makeFromRequest($request)
        );
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customerPaymentMethod);
    }
}
