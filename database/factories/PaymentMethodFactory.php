<?php
namespace Database\Factories;

use App\Models\PaymentHandler;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use Illuminate\Database\Eloquent\Factories\Factory;


class PaymentMethodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake('pt_BR')->name(),
            'slug' => fake('pt_BR')->randomElement([
                PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD,
                PaymentMethodRepositoryInterface::PAYMENT_METHOD_DEBIT_CARD
            ]),
            'payment_handler_id' => PaymentHandler::factory()
        ];
    }
}
