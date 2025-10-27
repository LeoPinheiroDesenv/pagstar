<?php
namespace App\Services\PaymentHandler\Picpay;

use App\Repositories\CustomerCredentials\CustomerCredentialsRepositoryInterface;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use App\Exceptions\PaymentStatusNotMappedInHandlerService;
use App\Exceptions\CustomerCredentialsIncompleteHandler;
use App\Exceptions\HandlerServiceAuthenticationFailed;
use App\Exceptions\PaymentHandlerServiceException;
use App\Exceptions\CustomerCredentialsNotFound;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Exception;
use stdClass;
use Throwable;

class PicpayPixPaymentHandlerService implements PaymentHandlerServiceInterface
{
    private bool $shouldIncludeAdditionalFields = false;
    private bool $sentSuccessfully = false;
    private array $response;
    private string $failedMessage = '';

    private stdClass $createdPayment;
    private stdClass $paymentMethod;
    private stdClass $customerCredentials;

    public function __construct(private Client $httpClient, private readonly CustomerCredentialsRepositoryInterface $customerCredentialsRepository)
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

    public function handlerStatusToInternalStatus(): int
    {
        $statusToInternalStatus = [
            'PENDING' => PaymentStatusRepositoryInterface::AUTHORIZED,
            'CANCELED' => PaymentStatusRepositoryInterface::ABORTED,
            'DENIED' => PaymentStatusRepositoryInterface::DENIED,
            'ERROR' => PaymentStatusRepositoryInterface::NOT_FINISHED,
            'PAID' => PaymentStatusRepositoryInterface::CONFIRMED,
            'PARTIAL' => PaymentStatusRepositoryInterface::NOT_FINISHED,
            'PRE_AUTHORIZED' => PaymentStatusRepositoryInterface::AUTHORIZED,
            'REFUNDED' => PaymentStatusRepositoryInterface::REFUNDED,
            'CHARGEBACK' => PaymentStatusRepositoryInterface::CHARGEDBACK
        ];

        $currentStatus = $this->response['transactions'][0]['transactionStatus'] ?? $this->response['data']['status'] ?? null;

        if (!isset($statusToInternalStatus[$currentStatus])) {
            throw new PaymentStatusNotMappedInHandlerService();
        }

        return $statusToInternalStatus[$currentStatus];
    }

    public function getHandlerId(): string
    {
        return $this->response['id'];
    }

    public function cancelPayment($payment)
    {}

    public function getFailedMessage(): string
    {
        return $this->failedMessage;
    }

    public function getDataInHandler(stdClass $createdPayment,?array $requestContet = null): void
    {
        try {
            $this->response = $requestContet;
            $this->sentSuccessfully = true;
        } catch (Throwable $e)  {
            $this->failedMessage = $e->getMessage();
        }
    }

    public function getPaymentKey(): string|null
    {
        return $this->response['transactions'][0]['pix']['qrCode'] ? $this->response['transactions'][0]['pix']['qrCode'] : null;
    }

    public function autoConfigureWebHook(stdClass $customerCredentials): void
    {}

    public function shouldIncludeAdditionalFields(): bool
    {
        return $this->shouldIncludeAdditionalFields;
    }

    public function includeAdditionalFields(stdClass $response): stdClass
    {
        return $response;
    }

    private function moneyToCents(string|float $amount): int
    {

        if (is_int($amount)) {
            return $amount * 100;
        }
        if (is_float($amount)) {
            return (int) round($amount * 100);
        }

        $amountStr = (string) $amount;
        $sanitized = preg_replace('/[^\d,.]/', '', $amountStr);

        $lastDotPos = strrpos($sanitized, '.');
        $lastCommaPos = strrpos($sanitized, ',');

        if ($lastCommaPos !== false && ($lastDotPos === false || $lastCommaPos > $lastDotPos)) {
            $normalized = str_replace('.', '', $sanitized);
            $normalized = str_replace(',', '.', $normalized);
        } elseif ($lastDotPos !== false) {
            $normalized = str_replace(',', '', $sanitized);
        } else {
            $normalized = $sanitized;
        }
        $cents = bcmul($normalized, '100', 2);
        return (int) $cents;
    }

    private function send(): void
    {
        try {
            $accessToken = $this->getJwtToken();
            $expirationDate = new Carbon($this->createdPayment->expiration_date);
            $currentDate = now();
            $expiration = $currentDate->diffInSeconds($expirationDate);

            $fullUrl = config('payment_handler.picpay_pix_api_url') . 'api/v1/charge/pix';
            $header = [
                'Authorization' => "Bearer $accessToken",
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ];

            $responsibleDocumentLengh = strlen($this->createdPayment->responsible_document);
            $documentTypeKey = $responsibleDocumentLengh <= 11 ? 'CPF' : 'CNPJ';

            $body = [
                "paymentSource" => "GATEWAY",
                "smartCheckoutId" => $this->createdPayment->idempotence,
                "merchantChargeId" => $this->createdPayment->idempotence,
                "customer" => [
                    "name" => $this->createdPayment->responsible_name,
                    "documentType" => $documentTypeKey,
                    "document" => $this->createdPayment->responsible_document,
                    "email" => "email@xpto.com",
                ],
                "transactions" => [
                    [
                        "amount" => $this->moneyToCents($this->createdPayment->value),
                        "pix" => [
                            "expiration" => $expiration,
                        ]
                    ]
                ],
            ];

            $response = $this->httpClient->request('POST', $fullUrl, [
                'headers' => $header,
                'json' => $body,
                'verify' => false,
            ]);

            $bodyContents = $response->getBody()->getContents();
            $json = json_decode($bodyContents, true);
            $this->response = $json;
            $this->sentSuccessfully = true;
        } catch (Exception $e) {
            Log::emergency("Failure occurred while trying to send payment with the Handler:" . $e->getMessage());
            $this->failedMessage = $e->getMessage();
        }
    }

    private function setCustomerCredentials(int|null $paymentHandlerId = null): void
    {
        if (!$paymentHandlerId) {
            $paymentHandlerId = $this->paymentMethod->payment_handler->id;
        }

        $customerId = $this->createdPayment->customer_id;
        $customerCredentials = $this->customerCredentialsRepository->getByPaymentHandlerId(
            $paymentHandlerId,
            $customerId
        );

        $this->customerCredentials = $customerCredentials;

        if (!$customerCredentials) throw new CustomerCredentialsNotFound();
        if (!$customerCredentials->client_id) throw new CustomerCredentialsIncompleteHandler();
        if (!$customerCredentials->client_secret) throw new CustomerCredentialsIncompleteHandler();
    }

    private function checkEnvVariables(): void
    {
        $env = [
            config('payment_handler.picpay_pix_api_url'),
            config('payment_handler.picpay_token_live'),
        ];

        if (in_array(null, $env, true)) throw new PaymentHandlerServiceException("Picpay Pix service needs env variables");
    }

    private function getJwtToken(): string
    {
        try {
            $lockKey = "picpay_payments_" . $this->customerCredentials->customer_id;
            $cachedToken = Cache::get($lockKey);

            if ($cachedToken) {
                return $cachedToken;
            }

            $tokenReqPayload = [
                'grant_type' => 'client_credentials',
                'client_id' => $this->customerCredentials->client_id,
                'client_secret' => $this->customerCredentials->client_secret,
            ];

            $fullUrl = config('payment_handler.picpay_pix_api_url') . 'oauth2/token';
            $timeToLeave = config('payment_handler.picpay_token_live');

            $response = $this->httpClient->post($fullUrl, [
                'json' => $tokenReqPayload,
                'verify' => false
            ]);

            if ($response->getStatusCode() === 200) {
                $tokens = json_decode($response->getBody()->getContents(), true);
                $accessToken = $tokens['access_token'];
                Cache::put($lockKey, $accessToken, $timeToLeave);
                return $accessToken;
            } else {
                throw new \Exception('Failure occurred while trying to authenticate with the Picpay: Pix');
            }
        } catch (\Exception $e) {
            Log::emergency("Failure occurred while trying to authenticate with the Handler: " . $e->getMessage());
            throw new \Exception('Failure occurred while trying to authenticate with the Picpay: Pix');
        }
    }
}
