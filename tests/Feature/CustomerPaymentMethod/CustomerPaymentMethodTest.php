<?php

namespace Tests\Feature\CustomerPaymentMethod;

use App\Models\Customer;
use App\Models\CustomerPaymentMethod;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;

use Tests\TestCase;

class CustomerPaymentMethodTest extends TestCase
{
    private User $user;
    private Customer $customer;

    use RefreshDatabase;
    public function defineCRUDDependencies(): array
    {
        $this->user = User::factory()->create();
        $this->customer = Customer::factory()->create(['user_id'=>$this->user->id]);
        $paymentMethod =  PaymentMethod::factory()->create();

        return [
            'endpoint' => '/api/customer-payment-methods',
            'resource' => CustomerPaymentMethod::class,
            'body' => [
                "payment_method"=>[
                    [
                        "id"=> $paymentMethod->id
                    ]
                ]
            ]
        ];
    }

    public function test_create_resource(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs($this->user);
        $resourceCount = $mock['resource']::count();
        $response = $this->post($mock['endpoint'], $mock['body']);
        $resourceCountAfterCreate = $mock['resource']::count();
        $response->assertSuccessful();
        $this->assertEquals($resourceCount + 1, $resourceCountAfterCreate, 'The count of records in the database doesnt corresponde to the expected value.');
    }

    public function test_cant_create_resource_without_body(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint']);
        $response->assertUnprocessable();
        $this->assertIsArray($response->json(), 'Given value is not a array');
    }

    public function test_cant_create_resource_with_partial_body(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint'], $this->generatePartialBody($mock['body'], true));
        $response->assertUnprocessable();
        $this->assertIsArray($response->json(), 'Given value is not a array');
    }

    public function test_cant_create_resource_with_invalid_id(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs($this->user);
        $mock['body'] =  ["payment_method"=>[
                [
                    "id"=> 999999
                ]
            ]
        ];
        $response = $this->post($mock['endpoint'], $mock['body']);
        $response->assertStatus(422);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertArrayHasKey('valid_ids', $response->json(), 'Array does not contains key: message');
    }


    public function test_cant_create_resource_with_user_without_customer(): void
    {
        $mock = $this->defineCRUDDependencies();
        $this->user = User::factory()->create();
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint'], $mock['body']);
        $response->assertStatus(422);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertArrayHasKey('customer_id', $response->json(), 'Array does not contains key: message');
    }

    public function test_cant_create_resource_using_method_payment_transparent_and_not_transparent(): void
    {
        $mock = $this->defineCRUDDependencies();
        $paymentMethodTransparent =  PaymentMethod::factory()->create(['transparent'=>true]);
        $paymentMethodNotTransparent =  PaymentMethod::factory()->create(['transparent'=>false]);
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodTransparent->id];
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodNotTransparent->id];
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint'], $mock['body']);
        $response->assertStatus(422);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertArrayHasKey('all_payment_method_has_transparent', $response->json(), 'Array does not contains key: message');
    }

    public function test_cant_create_resource_using_method_payment_equals_but_diff_handlers(): void
    {
        $mock = $this->defineCRUDDependencies();
        $paymentMethodFirstHandler =  PaymentMethod::factory()->create(['slug'=> PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD]);
        $paymentMethodSecondHandler =  PaymentMethod::factory()->create(['slug'=>PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD]);
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodFirstHandler->id];
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodSecondHandler->id];
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint'], $mock['body']);
        $response->assertStatus(422);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertArrayHasKey('all_payment_method_diff', $response->json(), 'Array does not contains key: message');
    }

    public function test_cant_create_resource_using_method_payment_diff_diff_handlers_but_transparent_and_not_transparent(): void
    {
        $mock = $this->defineCRUDDependencies();
        $paymentMethodFirstHandler =  PaymentMethod::factory()->create(
            [
                'slug'=> PaymentMethodRepositoryInterface::PAYMENT_METHOD_WITH_HANDLER_INTERFACE,
                'transparent'=>false
            ]
        );
        $paymentMethodSecondHandler =  PaymentMethod::factory()->create(
            [
                'slug'=>PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD,
                  'transparent'=>true
            ]
        );
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodFirstHandler->id];
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodSecondHandler->id];
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint'], $mock['body']);
        $response->assertStatus(422);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertArrayHasKey('all_payment_method_has_transparent', $response->json(), 'Array does not contains key: message');
    }

    public function test_create_resource_using_method_payment_diff_and_diff_handlers(): void
    {
        $mock = $this->defineCRUDDependencies();
        $mock['body']['payment_method'] = [];
        $paymentMethodFirstHandler =  PaymentMethod::factory()->create(['slug'=> PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD]);
        $paymentMethodSecondHandler =  PaymentMethod::factory()->create(['slug'=>PaymentMethodRepositoryInterface::PAYMENT_METHOD_DEBIT_CARD]);
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodFirstHandler->id];
        $mock['body']['payment_method'][] = ["id"=>$paymentMethodSecondHandler->id];
        Passport::actingAs($this->user);
        $response = $this->post($mock['endpoint'], $mock['body']);
        $response->assertSuccessful();
    }

    public function test_return_resource_all(): void
    {
        $mock = $this->defineCRUDDependencies();
        $customerPaymentMethod = CustomerPaymentMethod::factory()->create(['customer_id'=>$this->customer->id]);
        Passport::actingAs($this->user);
        $resource = $mock['resource']::all()->first();
        $response = $this->get($mock['endpoint']);
        $response->assertStatus(200);
        $this->assertIsArray($response->json(), 'Given value is not a array');
    }

    private function generatePartialBody(array $body, bool $canReturnEmpty = false): array
    {
        $total = count($body);
        if ($total === 1 && $canReturnEmpty) {
            return [];
        }
        $length = ($total <= 2) ? 1 : rand(1, ($total - 2));
        return array_slice($body, 0, $length, true);
    }


}
