<?php
namespace App\Services\PaymentHandler\ONZ;

use Illuminate\Support\Facades\Log;
use App\Exceptions\CustomerCredentialsIncompleteHandler;
use App\Exceptions\CustomerCredentialsNotFound;
use App\Exceptions\HandlerServiceAuthenticationFailed;
use App\Exceptions\PaymentHandlerServiceException;
use App\Exceptions\PaymentStatusNotMappedInHandlerService;
use App\Repositories\CustomerCredentials\CustomerCredentialsRepositoryInterface;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use Carbon\Carbon;
use Exception;
use GuzzleHttp\Exception\RequestException;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use stdClass;
use Throwable;

class OnzPaymentHandlerService implements PaymentHandlerServiceInterface
{
    private bool $shouldIncludeAdditionalFields = false;
    private bool $sentSuccessfully = false;
    private array $response;
    private string $failedMessage = '';

    private stdClass $createdPayment;
    private stdClass $paymentMethod;
    private stdClass $customerCredentials;


    private $certPath;
    private $keyPath;

    public function __construct(private Client $httpClient,private readonly  CustomerCredentialsRepositoryInterface $customerCredentialsRepository)
    {}

    public function sendToHandler(stdClass $createdPayment, stdClass $paymentMethod): PaymentHandlerServiceInterface
    {
        $this->createdPayment = $createdPayment;
        $this->paymentMethod = $paymentMethod;
        $this->checkEnvVariables();
        $this->setCustomerCredentials();
        $this->send();

        return $this;
    }

    public function sentSuccessfully(): bool
    {
      return $this->sentSuccessfully;
    }

    public function getHandlerResponse(): array
    {
      return $this->response;
    }

    /**
     * @throws PaymentStatusNotMappedInHandlerService
     */
    public function handlerStatusToInternalStatus(): int
    {
        $onzStatusToInternalStatus=[
            'ATIVA'=> PaymentStatusRepositoryInterface::AUTHORIZED,
            'CONCLUIDA'=> PaymentStatusRepositoryInterface::CONFIRMED,
            'REMOVIDA_PELO_USUARIO_RECEBEDOR'=>PaymentStatusRepositoryInterface::VOIDED,
            'REMOVIDA_PELO_PSP'=>PaymentStatusRepositoryInterface::ABORTED
        ];

        $onzStatus = $this->response['status'];

        if(!isset($onzStatusToInternalStatus[$onzStatus])){
            throw new PaymentStatusNotMappedInHandlerService();
        }
        return $onzStatusToInternalStatus[$onzStatus];
    }

    public function getHandlerId(): string
    {
        return $this->response['txid'];
    }

    public function cancelPayment($payment)
    {
        try {
            $this->createdPayment = $payment;
            $handlerId = $payment->payment_handler->id;
            $this->setCustomerCredentials($handlerId);
            $acessToken = $this->getJwtToken();
            if(!$acessToken) throw new HandlerServiceAuthenticationFailed();

            $fullUrl = config('payment_handler.onz_api_url') . 'cob/'.$payment->handler_id;
            $header = [
                'Authorization' =>'Bearer '. $acessToken,
                'Content-Type' => 'application/json'
            ];

            $response = $this->httpClient->request('PUT',$fullUrl, [
                'headers' => $header,
                'cert' => [$this->certPath, null],
                'ssl_key' => [$this->keyPath, null],
                'verify' => false,
                'json'    => [
                    'status' => 'REMOVIDA_PELO_USUARIO_RECEBEDOR',
                ]
            ]);
           $bodyContents = $response->getBody()->getContents();
           $json = json_decode($bodyContents, true);
           dd($json);
           $this->response = $json;


        } catch (\Throwable $th) {
            dd($th);
        }
    }

    private function send(): void
    {
        try {

            $acessToken = $this->getJwtToken();
            $expirationDate =  new Carbon($this->createdPayment->expiration_date);
            $currentDate = now();
            $expiration =  $currentDate->diffInSeconds($expirationDate);

            $header = [
                'Authorization' =>'Bearer '. $acessToken,
                'Content-Type' => 'application/json'
            ];

            $responsibleDocumentLengh = strlen($this->createdPayment->responsible_document);
            $documentTypeKey = $responsibleDocumentLengh <= 11 ? 'cpf':'cnpj';
            $body = [
                'devedor'=>[
                    $documentTypeKey => $this->createdPayment->responsible_document,
                    'nome'=>$this->createdPayment->responsible_name
                ],
                'calendario' => [
                    'expiracao' => $expiration,
                ],
                'valor' => [
                    'original' => $this->createdPayment->value,
                    'modalidadeAlteracao' => 0,
                ],
                'chave' => $this->customerCredentials->pix_key,
                'infoAdicionais' => [
                    [
                        'nome' => 'txid',
                        'valor' => $this->createdPayment->idempotence,
                    ],
                ],
            ];

            $fullUrl = config('payment_handler.onz_api_url') . 'cob';
            $timeToLeave = config('payment_handler.onz_token_live');

            $response = $this->httpClient->request('POST',$fullUrl, [
                'headers' => $header,
                'json' => $body,
                'cert' => [$this->certPath, null],
                'ssl_key' => [$this->keyPath, null],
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
        if(!$customerCredentials->certificate) throw new CustomerCredentialsIncompleteHandler();
        if(!$customerCredentials->certificate_key) throw new CustomerCredentialsIncompleteHandler();


        $this->customerCredentials = $customerCredentials;
        $this->certPath = Storage::disk('local')->path('private_certificates/'.$customerCredentials->certificate);
        $this->keyPath = Storage::disk('local')->path('private_certificates/'.$customerCredentials->certificate_key);
    }

    private function checkEnvVariables():void{

        $env = [
            config('payment_handler.onz_api_url'),
        ];
        if(in_array(null,$env,true))  throw new PaymentHandlerServiceException("ONZ service need env variables");
    }

    private function getJwtToken(): ?string
    {
        try {
            $lockKey = "onz_payments_" . $this->customerCredentials->customer_id;
            $cachedToken = Cache::get($lockKey);

            if ($cachedToken) {
                return $cachedToken;
            }

            $tokenReqPayload = [
                'grant_type'    => 'client_credentials',
                'client_id'     => $this->customerCredentials->client_id,
                'client_secret' => $this->customerCredentials->client_secret,
            ];

            $fullUrl = config('payment_handler.onz_api_url') . 'oauth/token';
            $timeToLeave = config('payment_handler.onz_token_live');

            // Removemos 'cert' e 'ssl_key' e usamos as configurações "curl"
            $response = $this->httpClient->post($fullUrl, [
		    'json' => $tokenReqPayload,
		    'verify' => false,
		    'cert' => $this->certPath,
		    'ssl_key' => [
			$this->keyPath,
			'onzsoftware'   // a senha, se a private_key tiver passphrase
		    ],
		]);

            if ($response->getStatusCode() === 201) {
                $tokens = json_decode($response->getBody()->getContents(), true);
                $accessToken = $tokens['access_token'];
                Cache::put($lockKey, $accessToken, $timeToLeave);
                return $accessToken;
            } else {
                throw new \Exception('Failure occurred while trying to authenticate with the Handler: ONZ');
            }
        } catch (\Exception $e) {
            dd($e);
            Log::emergency("Failure occurred while trying to authenticate with the Handler: " . $e->getMessage());
        }
    }


    public function getFailedMessage(): string{
       return $this->failedMessage;
    }


    public function getDataInHandler(stdClass $createdPayment,?array $requetContent = null): void
    {
        try {

            $this->createdPayment = $createdPayment;
            $handlerId = $createdPayment->payment_handler->id;
            $this->setCustomerCredentials($handlerId);
            $acessToken = $this->getJwtToken();
            if(!$acessToken) throw new HandlerServiceAuthenticationFailed();

            $fullUrl = config('payment_handler.onz_api_url') . 'cob/'.$createdPayment->handler_id;
            $header = [
                'Authorization' =>'Bearer '. $acessToken,
                'Content-Type' => 'application/json'
            ];

            $response = $this->httpClient->request('GET',$fullUrl, [
                'headers' => $header,
                'cert' => [$this->certPath, null],
                'ssl_key' => [$this->keyPath, null],
                'verify' => false,
            ]);
           $bodyContents = $response->getBody()->getContents();
           $json = json_decode($bodyContents, true);
           $this->response = $json;

		if (!isset($this->response['pixCopiaECola'])) {
		    $this->response['pixCopiaECola'] = $createdPayment->payment_key;
			Log::info("Chave gerado pelo banco");
		}

		$this->sentSuccessfully = true;

        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $this->failedMessage = $e->getMessage();
            }
        }
    }

    public function getPaymentKey(): string|null
    {
        return $this->response['pixCopiaECola'] ?  $this->response['pixCopiaECola'] : null;
    }

    public function autoConfigureWebHook(stdClass $customerCredentials): void{
        $webhookSuccess = true;
        try {


            $this->customerCredentials = $customerCredentials;
            if(!$this->customerCredentials->pix_key){
                return;
            }
            $this->certPath = Storage::disk('local')->path('private_certificates/'.$customerCredentials->certificate);
            $this->keyPath = Storage::disk('local')->path('private_certificates/'.$customerCredentials->certificate_key);
            $acessToken = $this->getJwtToken();

            $webhookSecret = $customerCredentials->payment_handler['webhook_secret'];

            $fullUrl = config('payment_handler.onz_api_url') . 'webhook/'.$this->customerCredentials->pix_key;

            $body =['webhookUrl'=> url('api/payments/webhook').'?webhook_secret='.$webhookSecret];

            $response = $this->httpClient->request('PUT',$fullUrl, [
                'headers' => [
                    'Authorization' =>'Bearer '. $acessToken,
                ],
                'json'=> ($body),
                'cert' => [$this->certPath, null],
                'ssl_key' => [$this->keyPath, null],
                'verify' => false,
            ]);

        } catch (Throwable $e) {
            $webhookSuccess = false;
            Log::emergency("
                A failure occurred while attempting to set up a
                webhook automatically.(CustomerCredentials:".$customerCredentials->id.")"
            );

        }

        $this->customerCredentialsRepository->setWebhookSuccess($customerCredentials->id,$webhookSuccess);
    }

    public function shouldIncludeAdditionalFields():bool
    {
        return $this->shouldIncludeAdditionalFields;
    }

    public function includeAdditionalFields(stdClass $response):stdClass
    {
        return $response;
    }
}
