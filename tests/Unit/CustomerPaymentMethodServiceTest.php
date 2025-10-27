<?php

namespace Tests\Unit;
use App\DTO\CustomerPaymentMethod\Create;
use App\DTO\CustomerPaymentMethod\Index;
use App\Repositories\CustomerPaymentMethod\CustomerPaymentMethodRepositoryInterface;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use App\Services\CustomerPaymentMethod\CustomerPaymentMethodService;
use PHPUnit\Framework\MockObject\MockObject;
use stdClass;
use Tests\TestCase;


class CustomerPaymentMethodServiceTest extends TestCase
{
    protected CustomerPaymentMethodService $customerPaymentMethodService;
    protected MockObject $customerPaymentMethodEloquentMock;
    protected MockObject $paymentMethodEloquentMock;

    public function setUp(): void
    {
        parent::setUp();
        $this->customerPaymentMethodEloquentMock = $this->getMockBuilder(CustomerPaymentMethodRepositoryInterface::class)->getMock();
        $this->paymentMethodEloquentMock = $this->getMockBuilder(PaymentMethodRepositoryInterface::class)->getMock();
        $this->customerPaymentMethodService = new CustomerPaymentMethodService( $this->customerPaymentMethodEloquentMock, $this->paymentMethodEloquentMock);

    }

    public function test_customer_payment_method_service_is_resolved()
    {
        $customerPaymentMethodService = app('App\Services\CustomerPaymentMethod\CustomerPaymentMethodServiceInterface');
        $this->assertInstanceOf('App\Services\CustomerPaymentMethod\CustomerPaymentMethodService', $customerPaymentMethodService);
    }


    public function test_customer_payment_method_store()
    {
        $createCustomerPaymentMethodDto = new Create(
            paymentMethodId: [fake('pt_BR')->randomNumber(),fake('pt_BR')->randomNumber()],
            userId: fake('pt_BR')->randomNumber(),
            customerId: fake('pt_BR')->randomNumber()
        );
        $this->customerPaymentMethodEloquentMock
            ->expects($this->once())
            ->method('deleteByCustomerId')
            ->willReturn(true);
        $this->customerPaymentMethodEloquentMock
            ->expects($this->once())
            ->method('store')
            ->willReturn(true);
        $this->customerPaymentMethodEloquentMock
            ->expects($this->once())
            ->method('getByCustomer')
            ->willReturn([]);

        $result = $this->customerPaymentMethodService->store($createCustomerPaymentMethodDto);
        $this->assertIsArray($result);
    }

    public function test_customer_payment_method_get_by_customer()
    {
        $indexCustomerPaymentMethod = new Index(
            userId: fake('pt_BR')->randomNumber(),
            customerId: fake('pt_BR')->randomNumber()
        );
        $this->paymentMethodEloquentMock
            ->expects($this->once())
            ->method('getByCustomer')
            ->willReturn([]);
        $result = $this->customerPaymentMethodService->getByCustomer($indexCustomerPaymentMethod);
        $this->assertIsArray($result);
    }
}
