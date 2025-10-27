<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;


class PaymentHandlerFactory extends Factory
{
    public function definition(): array
    {
        $password = fake('pt_BR')->password(10);
        return [
            'name' => fake('pt_BR')->name(),
            'slug' => fake('pt_BR')->randomElement(['onz']),
        ];
    }
}

