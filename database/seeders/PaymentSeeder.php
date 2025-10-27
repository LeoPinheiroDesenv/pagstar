<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Repositories\PaymentStatus\PaymentStatusRepositoryInterface;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar alguns clientes de exemplo se não existirem
        $customers = Customer::all();
        if ($customers->isEmpty()) {
            $customers = Customer::factory(3)->create();
        }

        // Obter métodos de pagamento existentes
        $paymentMethods = PaymentMethod::all();
        if ($paymentMethods->isEmpty()) {
            $this->command->warn('Nenhum método de pagamento encontrado. Execute PaymentMethodSeeder primeiro.');
            return;
        }

        // Obter status de pagamento existentes
        $paymentStatuses = PaymentStatus::all();
        if ($paymentStatuses->isEmpty()) {
            $this->command->warn('Nenhum status de pagamento encontrado. Execute PaymentStatusSeeder primeiro.');
            return;
        }

        // Criar pagamentos de exemplo usando o factory
        $this->command->info('Criando pagamentos de exemplo...');

        // Criar 10 pagamentos de exemplo
        Payment::factory(10)->create([
            'customer_id' => $customers->random()->id,
            'payment_method_id' => $paymentMethods->random()->id,
            'payment_handler_id' => $paymentMethods->random()->payment_handler_id,
            'payment_status_id' => $paymentStatuses->random()->id,
        ]);

        // Criar alguns pagamentos específicos para demonstração
        $this->createSpecificPayments($customers, $paymentMethods, $paymentStatuses);

        $this->command->info('Pagamentos criados com sucesso!');
    }

    /**
     * Criar pagamentos específicos para demonstração
     */
    private function createSpecificPayments($customers, $paymentMethods, $paymentStatuses)
    {
        // Pagamento PIX autorizado
        Payment::create([
            'value' => 100.50,
            'external_id' => 'PEDIDO-001',
            'idempotence' => 'pix-payment-001',
            'payment_method_id' => $paymentMethods->where('slug', 'pix')->first()->id,
            'payment_handler_id' => $paymentMethods->where('slug', 'pix')->first()->payment_handler_id,
            'customer_id' => $customers->first()->id,
            'payment_status_id' => PaymentStatusRepositoryInterface::AUTHORIZED,
            'responsible_name' => 'João Silva',
            'responsible_document' => '12345678901',
            'installments' => 1,
            'expiration_date' => now()->addHours(24),
            'due_date' => now()->addHours(24),
        ]);

        // Pagamento confirmado
        Payment::create([
            'value' => 250.00,
            'external_id' => 'PEDIDO-002',
            'idempotence' => 'pix-payment-002',
            'payment_method_id' => $paymentMethods->where('slug', 'pix')->first()->id,
            'payment_handler_id' => $paymentMethods->where('slug', 'pix')->first()->payment_handler_id,
            'customer_id' => $customers->first()->id,
            'payment_status_id' => PaymentStatusRepositoryInterface::CONFIRMED,
            'responsible_name' => 'Maria Santos',
            'responsible_document' => '98765432100',
            'installments' => 1,
            'expiration_date' => now()->addHours(48),
            'due_date' => now()->addHours(48),
            'handler_id' => 'handler-123456',
            'payment_key' => '00020126580014br.gov.bcb.pix...',
        ]);

        // Pagamento com cartão de crédito
        Payment::create([
            'value' => 500.00,
            'external_id' => 'PEDIDO-003',
            'idempotence' => 'card-payment-001',
            'payment_method_id' => $paymentMethods->where('slug', 'credit')->first()->id ?? $paymentMethods->first()->id,
            'payment_handler_id' => $paymentMethods->where('slug', 'credit')->first()->payment_handler_id ?? $paymentMethods->first()->payment_handler_id,
            'customer_id' => $customers->last()->id,
            'payment_status_id' => PaymentStatusRepositoryInterface::PENDING,
            'responsible_name' => 'Carlos Oliveira',
            'responsible_document' => '11122233344',
            'installments' => 3,
        ]);

        // Pagamento negado
        Payment::create([
            'value' => 75.25,
            'external_id' => 'PEDIDO-004',
            'idempotence' => 'denied-payment-001',
            'payment_method_id' => $paymentMethods->first()->id,
            'payment_handler_id' => $paymentMethods->first()->payment_handler_id,
            'customer_id' => $customers->random()->id,
            'payment_status_id' => PaymentStatusRepositoryInterface::DENIED,
            'responsible_name' => 'Ana Costa',
            'responsible_document' => '55566677788',
            'installments' => 1,
        ]);
    }
}
