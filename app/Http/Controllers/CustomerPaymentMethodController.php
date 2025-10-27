<?php
namespace App\Http\Controllers;

use App\Http\Requests\CustomerPaymentMethod\{IndexCustomerPaymentMethodRequest,StoreCustomerPaymentMethodRequest};
use App\Services\CustomerPaymentMethod\CustomerPaymentMethodServiceInterface;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use App\DTO\CustomerPaymentMethod\{Create,Index};
use Illuminate\Http\Response;
use App\Traits\HttpResponse;

class CustomerPaymentMethodController extends Controller
{
    use HttpResponse;
    public function __construct(
        protected CustomerPaymentMethodServiceInterface $customerPaymentMethodService
    ){}

    public function  store(StoreCustomerPaymentMethodRequest $request): Response
    {
        $customerPaymentMethod = $this->customerPaymentMethodService->store(
            Create::makeFromRequest($request)
        );
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customerPaymentMethod);
    }

    public function index(IndexCustomerPaymentMethodRequest $request): Response
    {
        $customerPaymentMethod = $this->customerPaymentMethodService->getByCustomer(
            Index::makeFromRequest($request)
        );
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customerPaymentMethod);
    }

}
