<?php

namespace Tests\Unit;

use App\Services\PaymentHandler\PagStar\PagStarPaymentHandlerService;
use App\Repositories\CustomerCredentials\CustomerCredentialsRepositoryInterface;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use App\Exceptions\CustomerCredentialsNotFound;
use App\Exceptions\CustomerCredentialsIncompleteHandler;
use App\Exceptions\PaymentHandlerServiceException;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Tests\TestCase;

class PagStarPaymentHandlerServiceTest extends TestCase
{
    private $httpClient;
    private $customerCredentialsRepository;
    private $service;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->httpClient = Mockery::mock(Client::class);
        $this->customerCredentialsRepository = Mockery::mock(CustomerCredentialsRepositoryInterface::class);
        
        $this->service = new PagStarPaymentHandlerService(
            $this->httpClient,
            $this->customerCredentialsRepository
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_sendToHandler_throws_exception_when_customer_credentials_not_found()
    {
        $createdPayment = (object) [
            'customer_id' => 1,
            'value' => 100.00,
            'responsible_name' => 'João Silva',
            'responsible_document' => '12345678901',
            'idempotence' => 'test-uuid',
            'external_id' => 'test-external-id',
            'expiration_date' => now()->addHour()->toDateTimeString()
        ];

        $paymentMethod = (object) [
            'payment_handler' => (object) ['id' => 1]
        ];

        $this->customerCredentialsRepository
            ->shouldReceive('getByPaymentHandlerId')
            ->with(1, 1)
            ->andReturn(null);

        $this->expectException(CustomerCredentialsNotFound::class);

        $this->service->sendToHandler($createdPayment, $paymentMethod);
    }

    public function test_sendToHandler_throws_exception_when_client_id_missing()
    {
        $createdPayment = (object) [
            'customer_id' => 1,
            'value' => 100.00,
            'responsible_name' => 'João Silva',
            'responsible_document' => '12345678901',
            'idempotence' => 'test-uuid',
            'external_id' => 'test-external-id',
            'expiration_date' => now()->addHour()->toDateTimeString()
        ];

        $paymentMethod = (object) [
            'payment_handler' => (object) ['id' => 1]
        ];

        $incompleteCredentials = (object) [
            'client_id' => null,
            'client_secret' => 'test-secret'
        ];

        $this->customerCredentialsRepository
            ->shouldReceive('getByPaymentHandlerId')
            ->with(1, 1)
            ->andReturn($incompleteCredentials);

        $this->expectException(CustomerCredentialsIncompleteHandler::class);

        $this->service->sendToHandler($createdPayment, $paymentMethod);
    }

    public function test_sendToHandler_throws_exception_when_client_secret_missing()
    {
        $createdPayment = (object) [
            'customer_id' => 1,
            'value' => 100.00,
            'responsible_name' => 'João Silva',
            'responsible_document' => '12345678901',
            'idempotence' => 'test-uuid',
            'external_id' => 'test-external-id',
            'expiration_date' => now()->addHour()->toDateTimeString()
        ];

        $paymentMethod = (object) [
            'payment_handler' => (object) ['id' => 1]
        ];

        $incompleteCredentials = (object) [
            'client_id' => 'test-client-id',
            'client_secret' => null
        ];

        $this->customerCredentialsRepository
            ->shouldReceive('getByPaymentHandlerId')
            ->with(1, 1)
            ->andReturn($incompleteCredentials);

        $this->expectException(CustomerCredentialsIncompleteHandler::class);

        $this->service->sendToHandler($createdPayment, $paymentMethod);
    }

    public function test_sendToHandler_throws_exception_when_env_variables_missing()
    {
        config(['payment_handler.pagstar_api_url' => null]);

        $createdPayment = (object) [
            'customer_id' => 1,
            'value' => 100.00,
            'responsible_name' => 'João Silva',
            'responsible_document' => '12345678901',
            'idempotence' => 'test-uuid',
            'external_id' => 'test-external-id',
            'expiration_date' => now()->addHour()->toDateTimeString()
        ];

        $paymentMethod = (object) [
            'payment_handler' => (object) ['id' => 1]
        ];

        $credentials = (object) [
            'client_id' => 'test-client-id',
            'client_secret' => 'test-secret',
            'customer_id' => 1
        ];

        $this->customerCredentialsRepository
            ->shouldReceive('getByPaymentHandlerId')
            ->with(1, 1)
            ->andReturn($credentials);

        $this->expectException(PaymentHandlerServiceException::class);

        $this->service->sendToHandler($createdPayment, $paymentMethod);
    }

    public function test_handlerStatusToInternalStatus_maps_statuses_correctly()
    {
        $testCases = [
            'PENDING' => PaymentStatusRepositoryInterface::AUTHORIZED,
            'PAID' => PaymentStatusRepositoryInterface::CONFIRMED,
            'CANCELED' => PaymentStatusRepositoryInterface::ABORTED,
            'DENIED' => PaymentStatusRepositoryInterface::DENIED,
            'ERROR' => PaymentStatusRepositoryInterface::NOT_FINISHED,
            'FAILED' => PaymentStatusRepositoryInterface::NOT_FINISHED,
            'EXPIRED' => PaymentStatusRepositoryInterface::ABORTED,
            'REFUNDED' => PaymentStatusRepositoryInterface::REFUNDED,
            'CHARGEBACK' => PaymentStatusRepositoryInterface::CHARGEDBACK
        ];

        foreach ($testCases as $pagStarStatus => $expectedInternalStatus) {
            // Simular resposta do handler
            $reflection = new \ReflectionClass($this->service);
            $responseProperty = $reflection->getProperty('response');
            $responseProperty->setAccessible(true);
            $responseProperty->setValue($this->service, ['status' => $pagStarStatus]);

            $result = $this->service->handlerStatusToInternalStatus();
            $this->assertEquals($expectedInternalStatus, $result);
        }
    }

    public function test_getHandlerId_returns_correct_id()
    {
        $testId = 'test-payment-id';
        
        $reflection = new \ReflectionClass($this->service);
        $responseProperty = $reflection->getProperty('response');
        $responseProperty->setAccessible(true);
        $responseProperty->setValue($this->service, ['id' => $testId]);

        $result = $this->service->getHandlerId();
        $this->assertEquals($testId, $result);
    }

    public function test_getPaymentKey_returns_qr_code()
    {
        $testQrCode = '00020126580014br.gov.bcb.pix...';
        
        $reflection = new \ReflectionClass($this->service);
        $responseProperty = $reflection->getProperty('response');
        $responseProperty->setAccessible(true);
        $responseProperty->setValue($this->service, [
            'pix' => ['qr_code' => $testQrCode]
        ]);

        $result = $this->service->getPaymentKey();
        $this->assertEquals($testQrCode, $result);
    }

    public function test_moneyToCents_converts_correctly()
    {
        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('moneyToCents');
        $method->setAccessible(true);

        $testCases = [
            '100.00' => 10000,
            '100,00' => 10000,
            '100' => 10000,
            100.50 => 10050,
            '1.234,56' => 123456
        ];

        foreach ($testCases as $input => $expected) {
            $result = $method->invoke($this->service, $input);
            $this->assertEquals($expected, $result);
        }
    }
}
