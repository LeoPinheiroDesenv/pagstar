<?php

namespace Tests\Feature\PaymentMethod;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use Tests\CRUDTest;
use Tests\TestCase;

class PaymentMethodTest extends TestCase
{
    use RefreshDatabase;
    public function defineCRUDDependencies(): array
    {

        $password = fake('pt_BR')->password(10);
        return [
            'endpoint' => '/api/payment-methods',
            'resource' => PaymentMethod::class,
            'body' => [
            ]
        ];
    }

    public function test_resources_return_all()
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());
        $resourceCount = $mock['resource']::all()->count();
        $response = $this->get($mock['endpoint']);
        $response->assertStatus(200);
        $response->assertJsonCount($resourceCount);
        $this->assertIsArray($response->json(), 'Given value is not a ARRAY');
    }
}
