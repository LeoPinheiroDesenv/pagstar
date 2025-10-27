<?php

namespace Database\Seeders;

use App\Models\PaymentHandler;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PagStarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar PaymentHandler PagStar
        $pagStarHandler = PaymentHandler::create([
            'name' => 'PagStar',
            'slug' => 'pagstar',
            'webhook_secret' => 'pagstar_webhook_secret_' . uniqid(),
            'webhook_auto_config' => true
        ]);

        // Criar PaymentMethod PIX para PagStar
        PaymentMethod::create([
            'name' => 'PIX PagStar',
            'slug' => 'pix',
            'transparent' => true,
            'payment_handler_id' => $pagStarHandler->id
        ]);

        $this->command->info('PagStar PaymentHandler and PaymentMethod created successfully!');
    }
}
