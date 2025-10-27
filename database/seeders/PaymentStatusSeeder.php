<?php

namespace Database\Seeders;

use App\Models\PaymentStatus;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::GENERATED
            ],
            [
                'name'=>'payment_generated'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::NOT_FINISHED
            ],
            [
                'name'=>'payment_not_finished'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::AUTHORIZED
            ],
            [
                'name'=>'payment_authorized'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::CONFIRMED
            ],
            [
                'name'=>'payment_confirmed'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::DENIED
            ],
            [
                'name'=>'payment_denied'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::VOIDED
            ],
            [
                'name'=>'payment_voided'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::REFUNDED
            ],
            [
                'name'=>'payment_refunded'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::PENDING
            ],
            [
                'name'=>'payment_pending'
            ]
        );

        PaymentStatus::updateOrCreate(
            [
                'id'=>PaymentStatusRepositoryInterface::ABORTED
            ],
            [
                'name'=>'payment_aborted'
            ]
        );
    }
}
