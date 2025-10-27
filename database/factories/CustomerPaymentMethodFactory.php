<?php
namespace Database\Factories;

use App\Models\Customer;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerPaymentMethodFactory extends Factory
{

    public function definition(): array
    {

        return [
            'customer_id' => Customer::factory(),
            'payment_method_id'=>PaymentMethod::factory()
        ];
    }
}
