<?php

namespace Tests\Unit;

use App\Repositories\Customer\CustomerRepositoryInterface;
use \Illuminate\Database\Eloquent\ModelNotFoundException;
use  \PHPUnit\Framework\MockObject\MockObject;
use App\Services\Customer\CustomerService;
use App\DTO\Customer\Create;
use Tests\TestCase;
use stdClass;

class CustomerServiceTest extends TestCase
{
    protected CustomerService $customerService;
    protected MockObject $customerEloquentMock;

    public function setUp(): void
    {
        parent::setUp();
        $this->customerEloquentMock = $this->getMockBuilder(CustomerRepositoryInterface::class)->getMock();
        $this->customerService = new CustomerService($this->customerEloquentMock);
    }
    public function test_customer_service_is_resolved()
    {
        $customerService = app('App\Services\Customer\CustomerServiceInterface');
        $this->assertInstanceOf('App\Services\Customer\CustomerService', $customerService);
    }

    public function test_customer_store()
    {
        $dataReturn = new stdClass();
        $createCustomerDto = new Create(
            name:fake('pt_BR')->name(),
            url: fake('pt_BR')->url(),
            email: fake('pt_BR')->email(),
            password:fake('pt_BR')->password()
        );
        $this->customerEloquentMock
            ->expects($this->once())
            ->method('store')
            ->willReturn($dataReturn);

        $result = $this->customerService->store($createCustomerDto);
        $this->assertInstanceOf(stdClass::class, $result);
        $this->assertNotNull($result);
    }
    public function test_get_all()
    {
        $dataReturn = [];
        $this->customerEloquentMock->expects($this->once())
            ->method('getAll')
            ->willReturn($dataReturn);

        $result = $this->customerService->getAll();
        $this->assertIsArray($result);
        $this->assertNotNull($result);
    }

    public function test_find_or_fail_failed()
    {
        $this->customerEloquentMock
            ->expects($this->once())
            ->method('findOrFail')
            ->willThrowException(new ModelNotFoundException());

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $customerId = fake('pt_BR')->numberBetween();
        $result = $this->customerService->findOrFail($customerId);
    }

    public function test_find_or_fail_success()
    {
        $createCustomerDto = new Create(
            name:fake('pt_BR')->name(),
            url: fake('pt_BR')->url(),
            email: fake('pt_BR')->email(),
            password:fake('pt_BR')->password()
        );
        $willReturn = new stdClass();
        $willReturn->name = $createCustomerDto->name;

        $this->customerEloquentMock->expects($this->once())
            ->method('findOrFail')
            ->willReturn($willReturn);

        $this->customerService->store($createCustomerDto);
        $customerId = 1;
        $customer = $this->customerService->findOrFail($customerId);
        $this->assertInstanceOf(stdClass::class, $customer);
        $this->assertEquals($createCustomerDto->name,$customer->name);
    }

    public function test_update()
    {
        $willReturn = new stdClass();
        $willReturn->name =  fake('pt_BR')->name();
        $willReturn->url = fake('pt_BR')->url();

        $createCustomerDto = new Create(
            name:fake('pt_BR')->name(),
            url: fake('pt_BR')->url(),
            email: fake('pt_BR')->email(),
            password:fake('pt_BR')->password()
        );

        $this->customerEloquentMock->expects($this->once())
            ->method('update')
            ->willReturn($willReturn);

        $customerId =fake('pt_BR')->randomNumber();
        $data = (array) $willReturn;
        $customerUpdated = $this->customerService->update($customerId, $data);
        $this->assertInstanceOf(stdClass::class, $customerUpdated);
        $this->assertNotEquals($createCustomerDto->name,$customerUpdated->name);
    }

    public function test_updated_not_found()
    {
        $this->customerEloquentMock
            ->expects($this->once())
            ->method('update')
            ->willThrowException(new ModelNotFoundException());
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $customerId = fake('pt_BR')->numberBetween();
        $customerUpdated = $this->customerService->update($customerId,[]);
    }

    public function test_delete()
    {
        $this->customerEloquentMock
            ->expects($this->once())
            ->method('delete')
            ->willReturn(true);

        $result = $this->customerService->delete(
            fake('pt_BR')->randomNumber()
        );
        $this->assertTrue($result);
    }

    public function test_delete_not_found_id()
    {
        $this->customerEloquentMock
            ->expects($this->once())
            ->method('delete')
            ->willThrowException(new ModelNotFoundException());
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $customerId = fake('pt_BR')->numberBetween();
        $result = $this->customerService->delete($customerId);
    }

}
