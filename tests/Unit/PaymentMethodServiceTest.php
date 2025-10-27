<?php

namespace Tests\Unit;

use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use App\Services\Customer\CustomerService;
use App\Services\PaymentMethod\PaymentMethodService;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class PaymentMethodServiceTest extends TestCase
{

    protected PaymentMethodService $paymentMethodService;
    protected MockObject $paymentMethodEloquentMock;

    public function setUp(): void
    {
        parent::setUp();
        $this->paymentMethodEloquentMock = $this->getMockBuilder(PaymentMethodRepositoryInterface::class)->getMock();
        $this->paymentMethodService = new PaymentMethodService($this->paymentMethodEloquentMock);
    }
    public function test_payment_methods_service_is_resolved()
    {
        $paymentMethodService = app('App\Services\PaymentMethod\PaymentMethodServiceInterface');
        $this->assertInstanceOf('App\Services\PaymentMethod\PaymentMethodService', $paymentMethodService);
    }

    public function test_get_all()
    {
        $dataReturn = [];
        $this->paymentMethodEloquentMock->expects($this->once())
            ->method('getAll')
            ->willReturn($dataReturn);

        $result = $this->paymentMethodService->getAll();
        $this->assertIsArray($result);
        $this->assertNotNull($result);
    }

}
