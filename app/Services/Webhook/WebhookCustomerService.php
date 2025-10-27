<?php

namespace App\Services\Webhook;

use App\Exceptions\CustomerWebhookException;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Repositories\Payment\PaymentRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\App;
use stdClass;


class WebhookCustomerService implements  WebhookCustomerServiceInterface
{
    private string $customerUrl;
    private string $idempotence;
    private string $externalId;
    private int $customerId;
    private ?array $paymentData;
    private array $body;

    private PaymentHandlerServiceInterface $handlerService;

    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private Client $httpClient,
        private CustomerRepositoryInterface $customerRepository
    ){}

    /**
     * @throws GuzzleException
     * @throws CustomerWebhookException
     */
    public function notifyCustomerPayment(string $idempotence, string $externalId, int $customerId): void
    {
        $this->idempotence = $idempotence;
        $this->externalId = $externalId;
        $this->customerId = $customerId;

        $this->getPaymentData();
        $this->customerUrl = $this->getCustomerUrl();
        $this->prepareBody();
        $this->send();
    }

    /**
     * @throws GuzzleException
     * @throws CustomerWebhookException
     */
    private function send():void
    {
        try {
            $this->httpClient->request('POST', $this->customerUrl, [
                'json' => $this->body
            ]);
        } catch (RequestException|Exception $e) {
            $message = '(CustomerId:'.$this->customerId.',Idempotence:'.$this->idempotence.') ';
            $message .= 'Failure occurred while trying to synchronize the payment with the Customer.'.$e->getMessage();
            throw new CustomerWebhookException($message);
        }
    }

    private function getCustomerUrl():string
    {
        if($this->paymentData){
            return $this->paymentData['customer']['url'];
        }
        $customer = $this->customerRepository->findOrFail($this->customerId);
        return $customer->url;
    }

    private function prepareBody():void
    {
        $this->body['status'] = 'Internal Error';
        if($this->paymentData){
            $this->body = $this->paymentData;
        }
    }

    private function getPaymentData():void
    {
        $this->paymentData = $this->paymentRepository->getPaymentDataToCallBack($this->idempotence,$this->externalId,$this->customerId);
    }


    public function autoConfigureWebHookInHandler(stdClass $customerCredentials,string $paymentHandlerSlug): void
    {
        $this->setHandlerService($paymentHandlerSlug);
        $this->handlerService->autoConfigureWebHook($customerCredentials);
    }

    private function setHandlerService(string $paymentHandlerSlug): void
    {
        $this->handlerService = App::make(PaymentHandlerServiceInterface::class, ['slug' => $paymentHandlerSlug]);
    }
}
