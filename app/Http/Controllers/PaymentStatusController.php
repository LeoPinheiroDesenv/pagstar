<?php

namespace App\Http\Controllers;

use App\Services\PaymentStatus\PaymentStatusServiceInterface;
use Illuminate\Http\Request;
use App\Traits\HttpResponse;
use Illuminate\Http\Response;

class PaymentStatusController extends Controller
{
    use HttpResponse;

    public function __construct(
        private readonly PaymentStatusServiceInterface $paymentService
    )
    {}

    public function getAll(): Response
    {
        $paymentStatus = $this->paymentService->getAll();
        return $this->sendResponse(statusCode: Response::HTTP_OK, responseData:$paymentStatus);
    }
}
