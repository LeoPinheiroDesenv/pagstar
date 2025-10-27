<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class PaymentStatusFactory extends Factory
{

    public function definition(): array
    {
        return [
            'id'=> 1,
            'name' => 'payment_generated'
        ];
    }
}
