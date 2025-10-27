<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use App\Services\Customer\CustomerServiceInterface;
use App\Http\Requests\Customer\{
    StoreCustomerRequest,
    UpdateCustomerRequest
};
use Illuminate\Http\Response;
use App\Traits\HttpResponse;
use App\DTO\Customer\Create;

class CustomerController extends Controller
{
    use HttpResponse;
    public function __construct(
        protected CustomerServiceInterface $customerService
    ){}

    public function index(): Response
    {
        $customers = $this->customerService->getAll();
        return $this->sendResponse(responseData:$customers);
    }

    public function store(StoreCustomerRequest $request): Response
    {
        $customer = $this->customerService->store(
            Create::makeFromRequest($request)
        );
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customer);
    }

    public function show($id): Response
    {
        $customer = $this->customerService->findOrFail($id);
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customer);
    }

    public function update(UpdateCustomerRequest $request,$id): Response
    {
        $customer = $this->customerService->update($id, $request->validated());
        return $this->sendResponse(statusCode: ResponseAlias::HTTP_OK, responseData:$customer);
    }

    public function destroy($id): Response
    {
        $this->customerService->delete($id);
        return $this->sendResponse(ResponseAlias::HTTP_NO_CONTENT);
    }
}
