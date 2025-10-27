<?php
namespace App\Services\PaymentHandler\Picpay;


use App\Repositories\CustomerCredentials\CustomerCredentialsRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use App\Exceptions\CustomerCredentialsIncompleteHandler;
use App\Exceptions\PaymentHandlerServiceException;
use App\Exceptions\CustomerCredentialsNotFound;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use Exception;
use Carbon\CarbonImmutable;
use stdClass;
use Throwable;

class PicpayWalletPaymentHandlerService implements PaymentHandlerServiceInterface
{
    private bool $shouldIncludeAdditionalFields = true;
    private bool $sentSuccessfully = false;
    private array $response;
    private string $failedMessage = '';

    private stdClass $createdPayment;
    private stdClass $paymentMethod;
    private stdClass $customerCredentials;


    public function __construct(private Client $httpClient,private readonly  CustomerCredentialsRepositoryInterface $customerCredentialsRepository)
    {}

    public function sendToHandler(stdClass $createdPayment, stdClass $paymentMethod): PaymentHandlerServiceInterface{
        $this->createdPayment = $createdPayment;
        $this->paymentMethod = $paymentMethod;
        $this->checkEnvVariables();
        $this->setCustomerCredentials();
        $this->send();
        return $this;
    }

    public function getDataInHandler(stdClass $createdPayment,?array $requetContent = null): void
    {
        try {

            $this->createdPayment = $createdPayment;
            $handlerId = $createdPayment->payment_handler->id;
            $paymentHandlerId = $createdPayment->handler_id;
            $this->setCustomerCredentials($handlerId);
            $fullUrl = config('payment_handler.picpay_api_url') . "ecommerce/public/payments/$paymentHandlerId/status";
            $header = [
                'x-picpay-token' =>$this->customerCredentials->client_id,
                'Content-Type' => 'application/json',
                'Accept'         => 'application/json',
            ];

            $response = $this->httpClient->request('GET',$fullUrl, [
                'headers' => $header,
                'verify' => false,
            ]);
            $bodyContents = $response->getBody()->getContents();
            $json = json_decode($bodyContents, true);
            $this->response = $json;
            $this->sentSuccessfully = true;
        } catch (Throwable $exception) {
            $this->failedMessage = $exception->getMessage();
        }
    }

    public function autoConfigureWebHook(stdClass $customerCredentials): void{
    }

    public function handlerStatusToInternalStatus(): int{
        $status = PaymentStatusRepositoryInterface::GENERATED;
        if(isset($this->response['status'])){
            $picPayStatusToInternalStatus=[
                'created'=> PaymentStatusRepositoryInterface::GENERATED,
                'expired'=> PaymentStatusRepositoryInterface::VOIDED,
                'authorized'=> PaymentStatusRepositoryInterface::AUTHORIZED,
                'paid'=> PaymentStatusRepositoryInterface::CONFIRMED,
                'refunded'=> PaymentStatusRepositoryInterface::REFUNDED,
                'chargeback'=> PaymentStatusRepositoryInterface::REFUNDED,
            ];
            $status = $picPayStatusToInternalStatus[$this->response["status"]];
        }
        return $status;
    }

    public function getPaymentKey(): string|null{
        return $this->response['qrcode']['content'] ?  $this->response['qrcode']['content'] : null;
    }


    public function getHandlerId(): string{
        return $this->response['referenceId'];
    }

    public function sentSuccessfully(): bool{
      return $this->sentSuccessfully;
    }

    public function getHandlerResponse(): array{
      return $this->response;
    }

    public function getFailedMessage(): string{
       return $this->failedMessage;
    }

    private function send(): void{

        try {

            $expirationDate = CarbonImmutable::parse($this->createdPayment->expiration_date);
            $expirationDate = $expirationDate->setTimezone('America/Sao_Paulo');
            $expirationDate = $expirationDate->addHours(3);

            $parts = preg_split('/\s+/', trim($this->createdPayment->responsible_name)); // divide por 1 + espaços
            $firstName = array_shift($parts);              // remove e devolve o primeiro elemento
            $lastName  = implode(' ', $parts) ?: $firstName;

            $header = [
                'x-picpay-token' =>$this->customerCredentials->client_id,
                'Content-Type' => 'application/json',
                'Accept'         => 'application/json',
            ];


            $callbackUrl = app()->isLocal()
            ? 'https://webhook.site/642940da-2c5a-4ffc-afc3-68bdb629a7ff'
            : url('/api/payments/webhook?webhook_secret=picpay_1x');

            $body = [
                "returnUrl"=>"http://www.sualoja.com.br/cliente/pedido/102030",
                "referenceId"=>$this->createdPayment->idempotence,
                "callbackUrl"=>$callbackUrl,
                "expiresAt"=>$expirationDate->toIso8601String(),
                "value"=> $this->createdPayment->value,
                "buyer"=>[
                    "firstName"=>$firstName,
                    "lastName"=> $lastName,
                    "document"=> $this->createdPayment->responsible_document
                ]
            ];

            $fullUrl = config('payment_handler.picpay_api_url') . 'ecommerce/public/payments';
            $response = $this->httpClient->request('POST',$fullUrl, [
                'headers' => $header,
                'json' => $body,
                'verify' => false,
            ]);

            $bodyContents = $response->getBody()->getContents();
            $json = json_decode($bodyContents, true);
            $this->response = $json;
            $this->sentSuccessfully = true;
        } catch (Exception $e) {
            Log::emergency("Failure occurred while trying to send payment with the Handler:". $e->getMessage());
            $this->failedMessage = $e->getMessage();
        }

    }

    private function checkEnvVariables():void{

        $env = [
            config('payment_handler.picpay_api_url'),
        ];
        if(in_array(null,$env,true))  throw new PaymentHandlerServiceException("PICPAY service need env variables");
    }

    private function setCustomerCredentials(int|null $paymentHandlerId = null):void{

        if(!$paymentHandlerId){
            $paymentHandlerId = $this->paymentMethod->payment_handler->id;
        }
        $customerId = $this->createdPayment->customer_id;
        $customerCredentials = $this->customerCredentialsRepository->getByPaymentHandlerId(
            $paymentHandlerId,
            $customerId
        );
        if(!$customerCredentials) throw new CustomerCredentialsNotFound();
        if(!$customerCredentials->client_id) throw new CustomerCredentialsIncompleteHandler();
        if(!$customerCredentials->client_secret) throw new CustomerCredentialsIncompleteHandler();
        $this->customerCredentials = $customerCredentials;
    }

    public function shouldIncludeAdditionalFields():bool
    {
        return $this->shouldIncludeAdditionalFields;
    }

    public function includeAdditionalFields(stdClass $response):stdClass
    {
        $response->payment_url = $this->response['paymentUrl'];
        return $response;
    }
}
