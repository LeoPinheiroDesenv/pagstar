<?php

namespace App\Services\Payment;

use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use Illuminate\Support\Facades\Log;
use App\Exceptions\{HandlerIdNotFound,
    PaymentHandlerServiceException,
    PaymentIdempotenceException,
    PaymentServiceException};
use App\Repositories\PaymentHistory\PaymentHistoryRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use App\DTO\PaymentHistory\Create as PaymentHistoryCreate;
use App\Repositories\Payment\PaymentRepositoryInterface;
use App\DTO\Payment\{Create,PaymentCard};
use Illuminate\Support\Facades\App;
use Exception;
use stdClass;


class PaymentService implements PaymentServiceInterface
{
    private PaymentHandlerServiceInterface $paymentHandlerService;


    public function __construct(
        protected PaymentRepositoryInterface $paymentRepository,
        protected  PaymentHistoryRepositoryInterface $paymentHistoryRepository
    ){}

    /**
     * @throws PaymentIdempotenceException
     * @throws PaymentServiceException
     */
    public function store(Create $createPaymentDto, stdClass $paymentMethod,stdClass $requestAllFields): stdClass
    {
        $idempotenceExist = $this->paymentRepository->checkIdempotence($createPaymentDto->idempotence);
        if($idempotenceExist){
            throw new PaymentIdempotenceException();
        }
        $createdPayment = $this->paymentRepository->store($createPaymentDto);
        $createdPayment = $this->includeAttributesNotSavedDataBase($createPaymentDto,$createdPayment);
        $this->sync($createdPayment,$paymentMethod,$requestAllFields);
        $this->makePaymentHistory($createdPayment);
        return $this->updatePaymentUsingHandlerData($createdPayment);
    }

    public function findOrFail($id)
    {
        return $this->paymentRepository->findOrFail($id);
    }


    /**
     * @throws HandlerIdNotFound
     */
    public function getDataInHandlerService(string $paymentHandlerId,?array $requetContent = null):stdClass
    {
        $createdPayment = $this->paymentRepository->getByHandlerId($paymentHandlerId);
        if(!$createdPayment){
            throw new HandlerIdNotFound("We received a request to obtain payment details from your handler, but the handler_id was not found.");
        }
        $paymentHandler = $createdPayment->payment_handler;
        $this->setPaymentHandlerService($paymentHandler->slug);
        $this->paymentHandlerService->getDataInHandler($createdPayment,$requetContent);
        $this->makePaymentHistory($createdPayment);
        return $this->updatePaymentUsingHandlerData($createdPayment,true);
    }

    private function makePaymentHistory($createdPayment): void
    {
        $sentSuccessfully = $this->paymentHandlerService->sentSuccessfully();
        if($sentSuccessfully){
            $paymentHandlerResponse = json_encode($this->paymentHandlerService->getHandlerResponse());
            $paymentId = $createdPayment->id;
            $paymentStatusId = $this->paymentHandlerService->handlerStatusToInternalStatus();
            $this->storePaymentHistory($paymentHandlerResponse,$paymentId,$paymentStatusId);
        }
    }
    private function updatePaymentUsingHandlerData($createdPayment,bool $getData = false): stdClass
    {
        $sentSuccessfully = $this->paymentHandlerService->sentSuccessfully();
        if($sentSuccessfully){
            $handlerId = $this->paymentHandlerService->getHandlerId();
            $paymentStatusId = $this->paymentHandlerService->handlerStatusToInternalStatus();
            $paymentKey = null;
            if(!$getData){
                $paymentKey = $this->paymentHandlerService->getPaymentKey();
            }
            $data = $this->paymentRepository->updatePaymentUsingHandlerData($createdPayment->id,$paymentStatusId,$handlerId,$paymentKey);
            if($this->paymentHandlerService->shouldIncludeAdditionalFields() && !$getData){
                return $this->paymentHandlerService->includeAdditionalFields($data);
            }
            return $data;
        }

        if(!$getData){
            $paymentStatusId = PaymentStatusRepositoryInterface::NOT_FINISHED;
            $this->paymentRepository->updatePaymentUsingHandlerData($createdPayment->id,$paymentStatusId);
            $message =  $this->paymentHandlerService->getFailedMessage();
        }
        Log::emergency("Failure occurred while trying to synchronize the payment with the Handler: $message");
        return $createdPayment;

    }
    /**
     * @throws PaymentServiceException
     * @throws PaymentHandlerServiceException
     */
    private function sync($createdPayment, $paymentMethod, $requestAllFields): void
    {
        try {
            $paymentHandler = $paymentMethod->payment_handler;
            $this->setPaymentHandlerService($paymentHandler->slug);
            $this->paymentHandlerService->sendToHandler($createdPayment,$paymentMethod,$requestAllFields);
        }catch(PaymentHandlerServiceException|Exception $e){
            $this->notFinishedPayment($createdPayment->id);
            throw $e;
        }
    }
    private function notFinishedPayment(int $paymentId): void
    {
        $paymentStatusId = PaymentStatusRepositoryInterface::NOT_FINISHED;
        $this->paymentRepository->updatePaymentUsingHandlerData($paymentId,$paymentStatusId);
    }
    private function storePaymentHistory(string $paymentHandlerResponse,int $paymentId,int $paymentStatusId):void
    {
        $paymentHistoryCreate =  new PaymentHistoryCreate($paymentHandlerResponse,$paymentId,$paymentStatusId);
        $this->paymentHistoryRepository->store($paymentHistoryCreate);
    }
    private function setPaymentHandlerService(string $paymentHandlerSlug): void
    {
        $this->paymentHandlerService = App::make(PaymentHandlerServiceInterface::class, ['slug' => $paymentHandlerSlug]);
    }
    private function includeAttributesNotSavedDataBase($createPaymentDto,$createdPayment){
       $createdPayment->expiration_date = $createPaymentDto->expirationDate;
       $createdPayment->instructions = $createPaymentDto->instructions;
       return $createdPayment;
    }
}
