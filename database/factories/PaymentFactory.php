<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;


class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $paymentMethod = PaymentMethod::factory()->create();
        return [
            'value'=> fake('pt_BR')->randomFloat(2, 10, 1000), // Entre 10.00 e 1000.00
            'external_id'=> fake('pt_BR')->randomNumber(6, true), // Número de 6 dígitos
            'idempotence'=> fake('pt_BR')->uuid(),
            'payment_method_id'=> $paymentMethod->id,
            'payment_handler_id' => $paymentMethod->payment_handler_id,
            'customer_id' => Customer::factory(),
            'payment_status_id'=> PaymentStatus::factory(),
            'responsible_name'=> fake('pt_BR')->name(),
            'responsible_document'=> $this->faker->randomElement(['59220927071','93908638054','89642116006']),
            'installments' => fake()->numberBetween(1, 12),
        ];
    }
}
