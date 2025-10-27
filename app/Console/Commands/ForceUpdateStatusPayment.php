<?php

namespace App\Console\Commands;

use App\Http\Controllers\WebHookController;
use App\Jobs\UpdatePaymentByHandlerId;
use App\Models\Payment;
use App\Services\Payment\PaymentServiceInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ForceUpdateStatusPayment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:force-update-payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Force update payment';

    /**
     * Execute the console command.
     */
    public function handle(PaymentServiceInterface $paymentService)
    {
        $statuses = [1,2,3]; // Substitua pelos status reais
        $payments = Payment::whereIn('payment_status_id', $statuses)->whereNotNull('handler_id')->cursor();

        foreach ($payments as $payment) {
            try {
                UpdatePaymentByHandlerId::dispatch($payment->handler_id)->delay(now()->addSecond(30));
                Log::info("Webhook for transaction {$payment->id} processed successfully.");
                sleep(3);
            } catch (\Exception $e) {
                Log::error("Error processing webhook for transaction {$payment->id}: {$e->getMessage()}");
            }
        }
    }
}

