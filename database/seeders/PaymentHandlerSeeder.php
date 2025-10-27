<?php

namespace Database\Seeders;

use App\Models\PaymentHandler;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentHandlerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentHandler::updateOrCreate(
            ['id'=>1],
            [
                'name'=>'ONZ',
                'slug'=>'onz',
                'webhook_secret'=>'onz-6v5sLY'
            ]
        );
        PaymentHandler::updateOrCreate(
            ['id'=>2],
            [
                'name'=>'EFI',
                'slug'=>'efi',
                'webhook_secret'=>'efi-3a2sAZ'
            ]
        );
    }
}
