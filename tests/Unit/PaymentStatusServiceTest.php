<?php

namespace Tests\Unit;

use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use App\Services\PaymentStatus\PaymentStatusService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use PHPUnit\Framework\MockObject\MockObject;

use stdClass;
use Tests\TestCase;


class PaymentStatusServiceTest extends TestCase
{
    protected PaymentStatusService $paymentStatusService;
    protected MockObject $paymentStatusEloquentMock;

    public function setUp(): void
    {
        parent::setUp();
        $this->paymentStatusEloquentMock = $this->getMockBuilder(PaymentStatusRepositoryInterface::class)->getMock();
        $this->paymentStatusService = new PaymentStatusService($this->paymentStatusEloquentMock);
    }

    public function test_payment_status_service_is_resolved()
    {
        $paymentStatusService = app('App\Services\PaymentStatus\PaymentStatusServiceInterface');
        $this->assertInstanceOf('App\Services\PaymentStatus\PaymentStatusService', $paymentStatusService);
    }

    public function test_get_all()
    {
        $dataReturn = [];
        $this->paymentStatusEloquentMock->expects($this->once())
            ->method('getAll')
            ->willReturn($dataReturn);

        $result = $this->paymentStatusService->getAll();
        $this->assertIsArray($result);
        $this->assertNotNull($result);
    }

    public function test_find_or_fail_failed()
    {
        $this->paymentStatusEloquentMock
            ->expects($this->once())
            ->method('findOrFail')
            ->willThrowException(new ModelNotFoundException());

        $this->expectException(ModelNotFoundException::class);
        $customerId = fake('pt_BR')->numberBetween();
        $result = $this->paymentStatusService->findOrFail($customerId);
    }

    public function test_find_or_fail_success()
    {
        $willReturn = new stdClass();
        $this->paymentStatusEloquentMock->expects($this->once())
            ->method('findOrFail')
            ->willReturn($willReturn);
        $paymentStatusId = 1;
        $paymentStatus = $this->paymentStatusService->findOrFail($paymentStatusId);
        $this->assertInstanceOf(stdClass::class, $paymentStatus);
    }
}
