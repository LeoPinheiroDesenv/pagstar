<?php

namespace Database\Seeders;


use App\Models\PaymentMethod;
use App\Repositories\PaymentMethod\PaymentMethodRepositoryInterface;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentMethod::updateOrCreate(
            ['id'=>1],
            [
                'name'=>'Pix',
                'slug'=>PaymentMethodRepositoryInterface::PAYMENT_METHOD_PIX,
                'transparent'=>true,
                'payment_handler_id'=>1
            ]
        );

        PaymentMethod::updateOrCreate(
            ['id'=>2],
            [
                'name'=>'Pix',
                'slug'=>PaymentMethodRepositoryInterface::PAYMENT_METHOD_PIX,
                'transparent'=>true,
                'payment_handler_id'=>2
            ]
        );

        PaymentMethod::updateOrCreate(
            ['id'=>3],
            [
                'name'=>'Cartão de Crédito',
                'slug'=>PaymentMethodRepositoryInterface::PAYMENT_METHOD_CREDIT_CARD,
                'transparent'=>true,
                'payment_handler_id'=> 2
            ]
        );
    }
}
