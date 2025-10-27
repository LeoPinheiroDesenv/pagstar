<?php

namespace Tests\Unit;

use App\DTO\Payment\Create;
use App\DTO\Payment\PaymentCard;
use App\Exceptions\PaymentIdempotenceException;
use App\Exceptions\PaymentServiceException;
use App\Repositories\Payment\PaymentRepositoryInterface;
use App\Repositories\PaymentHistory\PaymentHistoryRepositoryInterface;
use App\Services\Payment\PaymentService;
use PHPUnit\Framework\MockObject\MockObject;
use stdClass;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    protected PaymentService $paymentService;
    protected MockObject $paymentEloquentMock;
    protected MockObject $paymentHistoryEloquentMock;

    public function setUp(): void
    {
        parent::setUp();
        $this->paymentEloquentMock = $this->getMockBuilder(PaymentRepositoryInterface::class)->getMock();
        $this->paymentHistoryEloquentMock = $this->getMockBuilder(PaymentHistoryRepositoryInterface::class)->getMock();
        $this->paymentService = new PaymentService($this->paymentEloquentMock, $this->paymentHistoryEloquentMock);
    }

    public function test_payment_status_service_is_resolved()
    {
        $paymentService = app('App\Services\Payment\PaymentServiceInterface');
        $this->assertInstanceOf('App\Services\Payment\PaymentService', $paymentService);
    }

    public function test_payment_store()
    {
        $createPaymentDto = new Create(
            value:fake('pt_BR')->randomFloat(2,10),
            externalId:fake('pt_BR')->randomNumber(),
            idempotence:fake('pt_BR')->uuid(),
            paymentMethodId: fake('pt_BR')->randomNumber(),
            paymentHandlerId: fake('pt_BR')->randomNumber(),
            customerId: fake('pt_BR')->randomNumber(),
            paymentStatusId: fake('pt_BR')->randomNumber(),
            responsibleName:fake('pt_BR')->name(),
            responsibleDocument: fake('pt_BR')->randomElement(['59220927071','93908638054','89642116006']),
            installments: fake('pt_BR')->randomNumber(),
            expirationDate: null,
            instructions: null
        );

        $paymentMethod = (object)[
            'id'=>fake('pt_BR')->randomNumber(),
            'name'=>'Cartão de Crédito',
            'slug'=>'credit',
            'transparent'=>true,
            'payment_handler_id'=> fake('pt_BR')->randomNumber(),
            'payment_handler'=> (object) [
                'id'=>fake('pt_BR')->randomNumber(),
                'name'=>'onz',
                'slug'=>'onz'
            ]
        ];

        $paymentCard = new PaymentCard(
            cardNumber: fake('pt_BR')->creditCardNumber(),
            holderName: fake('pt_BR')->name(),
            expirationDate: fake('pt_BR')->creditCardExpirationDateString(),
            securityCode: '111',
            brand: fake('pt_BR')->randomElement(['master','visa','amex']),
        );

        $dataReturn = (object) [
            'id'=>1,
            'value'=> fake('pt_BR')->randomNumber(),
            'responsible_name'=> fake('pt_BR')->name(),
            'installments'=> fake('pt_BR')->randomNumber(),
        ];

        $this->paymentEloquentMock
            ->expects($this->once())
            ->method('store')
            ->willReturn($dataReturn);
        $result = $this->paymentService->store($createPaymentDto,$paymentMethod,$paymentCard);
        $this->assertInstanceOf(stdClass::class, $result);
    }

    public function test_payment_store_idempotence_error()
    {
        $createPaymentDto = new Create(
            value:fake('pt_BR')->randomFloat(2,10),
            externalId:fake('pt_BR')->randomNumber(),
            idempotence: "repeated_id_123",
            paymentMethodId: fake('pt_BR')->randomNumber(),
            paymentHandlerId: fake('pt_BR')->randomNumber(),
            customerId: fake('pt_BR')->randomNumber(),
            paymentStatusId: fake('pt_BR')->randomNumber(),
            responsibleName:fake('pt_BR')->name(),
            responsibleDocument: fake('pt_BR')->randomElement(['59220927071','93908638054','89642116006']),
            installments: fake('pt_BR')->randomNumber(),
            expirationDate: null,
            instructions: null
        );

        $paymentMethod = (object)[
            'id'=>fake('pt_BR')->randomNumber(),
            'name'=>'Cartão de Crédito',
            'slug'=>'credit',
            'transparent'=>true,
            'payment_handler_id'=> fake('pt_BR')->randomNumber()
        ];

        $paymentCard = new PaymentCard(
            cardNumber: fake('pt_BR')->creditCardNumber(),
            holderName: fake('pt_BR')->name(),
            expirationDate: fake('pt_BR')->creditCardExpirationDateString(),
            securityCode: '111',
            brand: fake('pt_BR')->randomElement(['master','visa','amex']),
        );

        $dataReturn = new stdClass();
        $this->paymentEloquentMock
            ->expects($this->once())
            ->method('checkIdempotence')
            ->willReturn(true);

        $this->expectException(PaymentIdempotenceException::class);
        $result = $this->paymentService->store($createPaymentDto,$paymentMethod,$paymentCard);
        $this->expectExceptionMessage("Idempotence repetiu, transação foi cancelada: repeated_id_123");
    }

}
