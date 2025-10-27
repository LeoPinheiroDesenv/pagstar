<?php

namespace Tests\Feature\Payment;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    private User $user;

    use RefreshDatabase;
    public function defineCRUDDependencies(): array
    {
        PaymentStatus::factory()->create(['id'=>2]);
        PaymentStatus::factory()->create(['id'=>1]);
        $this->user = User::factory()->create();
        $paymentMethod =  PaymentMethod::factory()->create();

        return [
            'endpoint' => '/api/payments',
            'resource' => Payment::class,
            'body' => [
                'value'=>  fake('pt_BR')->randomFloat(2,1.11,9999999.99),
                'external_id'=> (string) fake('pt_BR')->randomNumber(),
                'idempotence'=>fake('pt_BR')->uuid(),
                'payment_method_id'=> $paymentMethod->id,
                'payment_handler_id' => $paymentMethod->payment_handler_id,
                'customer_id' => Customer::factory()->create()->id,
                'responsible_name'=> fake('pt_BR')->name(),
                'responsible_document'=> fake('pt_BR')->randomElement(['59220927071','93908638054','89642116006']),
                'installments'=> fake('pt_BR')->randomNumber(),
                'payment_card'=>[
                    "card_number"=>fake('pt_BR')->creditCardNumber(),
                    "holder_name"=>fake('pt_BR')->name(),
                    "expiration_date"=>fake('pt_BR')->creditCardExpirationDateString(true,'m/Y'),
                    "security_code"=>"112",
                    "brand"=>fake('pt_BR')->randomElement(['visa','master','amex'])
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
        $response->assertSuccessful();
        $response->assertJson(['message' => __('messages.in_process')]);
    }
}
