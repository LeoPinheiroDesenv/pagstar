<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\Payment;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use Illuminate\Support\Facades\App;

class CancelPaymentsONZ extends Command
{

    private PaymentHandlerServiceInterface $paymentHandlerService;
    /**
     * Nome e assinatura do comando.
     *
     * @var string
     */
    protected $signature = 'app:cancel-payments-o-n-z {datetime : Data e hora para buscar pagamentos (formato: "YYYY-MM-DD HH:MM:SS")}';

    /**
     * Descrição do comando.
     *
     * @var string
     */
    protected $description = 'Cancela pagamentos de acordo com o status e a data/hora fornecida';

    /**
     * Executa o comando.
     */
    public function handle()
    {
        $this->paymentHandlerService = App::make(PaymentHandlerServiceInterface::class, ['slug' => "onz"]);

        // Captura o parâmetro "datetime" passado na linha de comando
        $datetime = $this->argument('datetime');

        // Converte a string em uma instância de Carbon
        $date = Carbon::parse($datetime);

        // Define os status que deseja filtrar
        $statuses = [1,2,3]; // Ajuste de acordo com os status reais da sua aplicação

        // Busca os pagamentos a partir da data/hora informada, considerando os status especificados
        $payments = Payment::whereIn('payment_status_id', $statuses)
            ->whereNotNull('handler_id')
            ->where('expiration_date', '>=', $date)->with('paymentHandler')
            ->get();

        // Itera sobre cada pagamento retornado
        foreach ($payments as $payment) {
            $stdPayment = json_decode($payment->toJson());
            $this->paymentHandlerService->cancelPayment($stdPayment);
            sleep(3);
        }
        $this->info('Pagamentos processados com sucesso a partir de ' . $date->format('Y-m-d H:i:s'));
    }
}
