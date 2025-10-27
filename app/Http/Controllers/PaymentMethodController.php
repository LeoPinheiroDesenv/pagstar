<?php

namespace App\Http\Controllers;

use App\Services\PaymentMethod\PaymentMethodServiceInterface;
use App\Traits\HttpResponse;
use Illuminate\Http\Response;


class PaymentMethodController extends Controller
{
    use HttpResponse;
    public function __construct(
        protected PaymentMethodServiceInterface $paymentMethodService
    ){}


    public function index(): Response
    {
        $paymentMethods = $this->paymentMethodService->getAll();
        return $this->sendResponse(responseData:$paymentMethods);
    }
}
