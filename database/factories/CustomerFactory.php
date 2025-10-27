<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $password = fake('pt_BR')->password(10);
        return [
            'name' => fake('pt_BR')->name(),
            'url' => 'https://webhook.site/b38f4486-f7f8-4ecb-8311-481dd169342e',
            'user_id' => User::factory()
        ];
    }
}
