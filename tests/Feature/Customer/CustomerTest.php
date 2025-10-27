<?php

namespace Tests\Feature\Customer;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;

use Tests\CRUDTest;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use CRUDTest, RefreshDatabase;

    public function defineCRUDDependencies(): array
    {

        $password = fake('pt_BR')->password(10);
        return [
            'endpoint' => '/api/customers',
            'resource' => Customer::class,
            'body' => [
                'name' => fake('pt_BR')->name(),
                'url' => fake('pt_BR')->url(),
                'email' => fake('pt_BR')->email(),
                'password' => $password,
                "password_confirmation"=>$password
            ]
        ];
    }
}
